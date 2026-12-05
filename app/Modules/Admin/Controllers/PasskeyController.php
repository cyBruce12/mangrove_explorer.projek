<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Passkey;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PasskeyController extends Controller
{
    private const STAFF_ROLES = ['super_admin', 'admin', 'ranger'];

    /**
     * Pastikan tabel passkeys tersedia meski php artisan migrate belum dijalankan manual.
     */
    private function ensureTable(): void
    {
        if (!Schema::hasTable('passkeys')) {
            Schema::create('passkeys', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('name', 120)->default('Google Passkey');
                $table->string('credential_id', 512)->unique();
                $table->text('public_key_pem');
                $table->integer('algorithm')->default(-7);
                $table->unsignedBigInteger('sign_count')->default(0);
                $table->json('transports')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamps();
                $table->index('user_id');
            });
        }
    }

    private function b64uEncode(string $bin): string
    {
        return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    }

    private function b64uDecode(string $b64u): string
    {
        $b64 = strtr($b64u, '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad > 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }
        return base64_decode($b64, true) ?: '';
    }

    private function resolveRpId(Request $request): string
    {
        return $request->getHost();
    }

    private function validateClientData(array $clientData, string $expectedType, string $expectedChallenge, Request $request): ?string
    {
        if (($clientData['type'] ?? '') !== $expectedType) {
            return 'Tipe verifikasi WebAuthn tidak valid.';
        }

        if (!isset($clientData['challenge']) || !hash_equals($expectedChallenge, (string) $clientData['challenge'])) {
            return 'Challenge Passkey tidak cocok atau sudah kadaluarsa. Silakan coba lagi.';
        }

        $origin = (string) ($clientData['origin'] ?? '');
        $expectedOrigin = $request->getSchemeAndHttpHost();
        $originHost = parse_url($origin, PHP_URL_HOST);

        if ($origin !== $expectedOrigin && $originHost !== $request->getHost()) {
            return 'Origin Passkey tidak cocok dengan domain situs ini.';
        }

        return null;
    }

    /**
     * Daftar Passkey milik admin yang sedang login
     */
    public function index(Request $request)
    {
        $this->ensureTable();

        $passkeys = Passkey::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Passkey $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'last_used_at' => $p->last_used_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') . ($p->last_used_at ? ' WIB' : ''),
                'created_at' => $p->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            ]);

        return response()->json([
            'success' => true,
            'passkeys' => $passkeys,
        ]);
    }

    /**
     * Generate opsi registrasi Passkey untuk admin yang sudah login
     */
    public function registerOptions(Request $request)
    {
        $this->ensureTable();

        $rpId = $this->resolveRpId($request);
        if (filter_var($rpId, FILTER_VALIDATE_IP)) {
            return response()->json([
                'success' => false,
                'message' => 'Passkey membutuhkan akses melalui domain HTTPS (seperti Ngrok) atau "localhost", bukan alamat IP langsung (' . $rpId . ').',
            ], 422);
        }

        $user = $request->user();
        $challenge = $this->b64uEncode(random_bytes(32));
        $request->session()->put('passkey_register_challenge', $challenge);

        $excludeCredentials = Passkey::where('user_id', $user->id)
            ->pluck('credential_id')
            ->map(fn ($id) => [
                'type' => 'public-key',
                'id' => $id,
            ])
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'publicKey' => [
                'challenge' => $challenge,
                'rp' => [
                    'name' => 'Mangrove Explorer Admin',
                    'id' => $rpId,
                ],
                'user' => [
                    'id' => $this->b64uEncode((string) ($user->uuid ?: $user->id)),
                    'name' => $user->email ?: $user->name,
                    'displayName' => $user->name,
                ],
                'pubKeyCredParams' => [
                    ['type' => 'public-key', 'alg' => -7],   // ES256 (ECDSA P-256)
                    ['type' => 'public-key', 'alg' => -257], // RS256 (RSA)
                ],
                'timeout' => 60000,
                'attestation' => 'none',
                'excludeCredentials' => $excludeCredentials,
                'authenticatorSelection' => [
                    'residentKey' => 'required',
                    'requireResidentKey' => true,
                    'userVerification' => 'preferred',
                ],
            ],
        ]);
    }

    /**
     * Simpan Passkey hasil registrasi dari browser
     */
    public function registerVerify(Request $request)
    {
        $this->ensureTable();

        $challenge = (string) $request->session()->pull('passkey_register_challenge', '');
        if ($challenge === '') {
            return response()->json(['success' => false, 'message' => 'Sesi challenge pendaftaran Passkey kadaluarsa.'], 422);
        }

        $credentialId = (string) $request->input('id', '');
        $clientDataB64 = (string) $request->input('response.clientDataJSON', '');
        $attestationB64 = (string) $request->input('response.attestationObject', '');
        $spkiB64 = (string) $request->input('response.publicKey', '');
        $alg = (int) $request->input('response.publicKeyAlgorithm', -7);
        $transports = $request->input('response.transports', []);
        $deviceName = trim((string) $request->input('name', 'Passkey Google / Perangkat'));

        $clientDataRaw = $this->b64uDecode($clientDataB64);
        $clientData = json_decode($clientDataRaw, true);

        if (!is_array($clientData)) {
            return response()->json(['success' => false, 'message' => 'Data clientDataJSON tidak valid.'], 422);
        }

        if ($err = $this->validateClientData($clientData, 'webauthn.create', $challenge, $request)) {
            return response()->json(['success' => false, 'message' => $err], 422);
        }

        // Ambil public key SPKI DER dari browser atau fallback decode CBOR attestationObject
        $spkiRaw = $spkiB64 !== '' ? $this->b64uDecode($spkiB64) : '';
        if ($spkiRaw === '' && $attestationB64 !== '') {
            $parsed = $this->extractKeyFromAttestation($this->b64uDecode($attestationB64));
            if ($parsed) {
                $spkiRaw = $parsed['spki'];
                $alg = $parsed['alg'];
            }
        }

        if ($credentialId === '' || $spkiRaw === '') {
            return response()->json(['success' => false, 'message' => 'Browser tidak mengirimkan kunci publik Passkey yang valid.'], 422);
        }

        $pem = "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode($spkiRaw), 64, "\n")
            . "-----END PUBLIC KEY-----\n";

        $keyResource = openssl_pkey_get_public($pem);
        if ($keyResource === false) {
            return response()->json(['success' => false, 'message' => 'Format kunci publik Passkey tidak valid.'], 422);
        }

        $passkey = Passkey::updateOrCreate(
            ['credential_id' => $credentialId],
            [
                'user_id' => $request->user()->id,
                'name' => Str::limit($deviceName ?: 'Passkey Google / Perangkat', 120, ''),
                'public_key_pem' => $pem,
                'algorithm' => $alg,
                'sign_count' => 0,
                'transports' => is_array($transports) ? $transports : [],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Passkey Google berhasil didaftarkan ke akun Anda!',
            'passkey' => [
                'id' => $passkey->id,
                'name' => $passkey->name,
            ],
        ]);
    }

    /**
     * Hapus Passkey tertentu milik admin yang sedang login
     */
    public function destroy(Request $request, int $id)
    {
        $this->ensureTable();

        $passkey = Passkey::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $passkey->delete();

        return response()->json([
            'success' => true,
            'message' => 'Passkey berhasil dihapus.',
        ]);
    }

    /**
     * Generate opsi login Passkey (tanpa password)
     */
    public function authOptions(Request $request)
    {
        $this->ensureTable();

        $rpId = $this->resolveRpId($request);
        if (filter_var($rpId, FILTER_VALIDATE_IP)) {
            return response()->json([
                'success' => false,
                'message' => 'Passkey Google memerlukan domain HTTPS (Ngrok) atau "localhost", bukan IP (' . $rpId . ').',
            ], 422);
        }

        $challenge = $this->b64uEncode(random_bytes(32));
        $request->session()->put('passkey_auth_challenge', $challenge);

        $allowCredentials = [];
        $loginInput = trim((string) $request->input('login', ''));
        if ($loginInput !== '') {
            $user = filter_var($loginInput, FILTER_VALIDATE_EMAIL)
                ? User::where('email', $loginInput)->first()
                : User::whereRaw('LOWER(name) = ?', [strtolower($loginInput)])->first();

            if ($user) {
                $allowCredentials = Passkey::where('user_id', $user->id)
                    ->pluck('credential_id')
                    ->map(fn ($id) => ['type' => 'public-key', 'id' => $id])
                    ->values()
                    ->all();
            }
        }

        return response()->json([
            'success' => true,
            'publicKey' => [
                'challenge' => $challenge,
                'rpId' => $rpId,
                'timeout' => 60000,
                'userVerification' => 'preferred',
                'allowCredentials' => $allowCredentials,
            ],
        ]);
    }

    /**
     * Verifikasi tanda tangan kriptografi Passkey saat Login
     */
    public function authVerify(Request $request)
    {
        $this->ensureTable();

        $challenge = (string) $request->session()->pull('passkey_auth_challenge', '');
        if ($challenge === '') {
            return response()->json(['success' => false, 'message' => 'Sesi challenge Passkey kadaluarsa. Silakan ulangi.'], 422);
        }

        $credentialId = (string) $request->input('id', '');
        $clientDataRaw = $this->b64uDecode((string) $request->input('response.clientDataJSON', ''));
        $authDataRaw = $this->b64uDecode((string) $request->input('response.authenticatorData', ''));
        $signatureRaw = $this->b64uDecode((string) $request->input('response.signature', ''));

        $clientData = json_decode($clientDataRaw, true);
        if (!is_array($clientData) || $authDataRaw === '' || $signatureRaw === '' || $credentialId === '') {
            return response()->json(['success' => false, 'message' => 'Payload autentikasi Passkey tidak lengkap.'], 422);
        }

        if ($err = $this->validateClientData($clientData, 'webauthn.get', $challenge, $request)) {
            return response()->json(['success' => false, 'message' => $err], 422);
        }

        $passkey = Passkey::with('user.role')->where('credential_id', $credentialId)->first();
        if (!$passkey || !$passkey->user) {
            return response()->json([
                'success' => false,
                'message' => 'Passkey ini belum terdaftar pada akun petugas manapun. Silakan masuk menggunakan Email/Google terlebih dahulu lalu daftarkan Passkey di dalam Dashboard Admin.',
            ], 404);
        }

        // Validasi rpIdHash & flag User Present pada authenticatorData
        if (strlen($authDataRaw) < 37) {
            return response()->json(['success' => false, 'message' => 'AuthenticatorData tidak valid.'], 422);
        }

        $expectedRpIdHash = hash('sha256', $this->resolveRpId($request), true);
        if (!hash_equals($expectedRpIdHash, substr($authDataRaw, 0, 32))) {
            return response()->json(['success' => false, 'message' => 'Hash domain RP Passkey tidak cocok.'], 422);
        }

        $flags = ord($authDataRaw[32]);
        if (($flags & 0x01) === 0) {
            return response()->json(['success' => false, 'message' => 'Verifikasi kehadiran pengguna (UP) gagal.'], 422);
        }

        $signCount = unpack('N', substr($authDataRaw, 33, 4))[1] ?? 0;

        // Verifikasi tanda tangan digital WebAuthn: authData || sha256(clientDataJSON)
        $signedPayload = $authDataRaw . hash('sha256', $clientDataRaw, true);
        $verified = openssl_verify($signedPayload, $signatureRaw, $passkey->public_key_pem, OPENSSL_ALGO_SHA256);

        if ($verified !== 1) {
            return response()->json(['success' => false, 'message' => 'Verifikasi tanda tangan kriptografi Passkey gagal.'], 401);
        }

        if ($passkey->sign_count > 0 && $signCount > 0 && $signCount <= $passkey->sign_count) {
            return response()->json(['success' => false, 'message' => 'Counter Passkey tidak valid (potensi duplikasi kredensial).'], 401);
        }

        $user = $passkey->user;
        if ($user->role && !in_array($user->role->code, self::STAFF_ROLES, true)) {
            return response()->json(['success' => false, 'message' => 'Akun ini tidak memiliki akses ke Panel Admin.'], 403);
        }

        if ($user->status === 'suspended') {
            return response()->json(['success' => false, 'message' => 'Akun Anda sedang ditangguhkan oleh Super Admin.'], 403);
        }

        $passkey->update([
            'sign_count' => $signCount,
            'last_used_at' => now(),
        ]);

        $user->forceFill(['last_login_at' => now()])->save();

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil masuk dengan Passkey Google!',
            'redirect' => route('admin.dashboard'),
        ]);
    }

    /**
     * Fallback parser sederhana untuk mengekstrak kunci publik COSE EC2 P-256 / RSA dari attestationObject CBOR
     */
    private function extractKeyFromAttestation(string $attestationBin): ?array
    {
        try {
            $offset = 0;
            $attObj = $this->cborDecode($attestationBin, $offset);
            if (!is_array($attObj) || empty($attObj['authData'])) {
                return null;
            }

            $authData = $attObj['authData'];
            $flags = ord($authData[32]);
            // Bit 6 (0x40) = AT (Attested credential data included)
            if (($flags & 0x40) === 0 || strlen($authData) < 55) {
                return null;
            }

            $credIdLen = unpack('n', substr($authData, 53, 2))[1];
            $coseOffset = 55 + $credIdLen;
            $coseBin = substr($authData, $coseOffset);

            $cOffset = 0;
            $cose = $this->cborDecode($coseBin, $cOffset);
            if (!is_array($cose)) {
                return null;
            }

            $kty = $cose[1] ?? null;
            $alg = (int) ($cose[3] ?? -7);

            // EC2 key (kty=2, crv=1 P-256)
            if ($kty === 2 && ($cose[-1] ?? null) === 1 && isset($cose[-2], $cose[-3])) {
                $x = str_pad($cose[-2], 32, "\x00", STR_PAD_LEFT);
                $y = str_pad($cose[-3], 32, "\x00", STR_PAD_LEFT);
                $uncompressedPoint = "\x04" . $x . $y;
                // DER prefix untuk P-256 SubjectPublicKeyInfo
                $spkiHeader = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
                return ['spki' => $spkiHeader . $uncompressedPoint, 'alg' => $alg];
            }

            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cborDecode(string $data, int &$offset)
    {
        if ($offset >= strlen($data)) {
            return null;
        }
        $initial = ord($data[$offset++]);
        $major = $initial >> 5;
        $info = $initial & 0x1F;

        $val = match (true) {
            $info < 24 => $info,
            $info === 24 => ord($data[$offset++]),
            $info === 25 => unpack('n', substr($data, ($offset += 2) - 2, 2))[1],
            $info === 26 => unpack('N', substr($data, ($offset += 4) - 4, 4))[1],
            default => 0,
        };

        switch ($major) {
            case 0: // Unsigned int
                return $val;
            case 1: // Negative int
                return -1 - $val;
            case 2: // Byte string
            case 3: // Text string
                $s = substr($data, $offset, $val);
                $offset += $val;
                return $s;
            case 4: // Array
                $arr = [];
                for ($i = 0; $i < $val; $i++) {
                    $arr[] = $this->cborDecode($data, $offset);
                }
                return $arr;
            case 5: // Map
                $map = [];
                for ($i = 0; $i < $val; $i++) {
                    $k = $this->cborDecode($data, $offset);
                    $v = $this->cborDecode($data, $offset);
                    $map[$k] = $v;
                }
                return $map;
            default:
                return null;
        }
    }
}
