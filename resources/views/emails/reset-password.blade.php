<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Reset Password</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px; color: #374151; }
        .container { max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid #e5e7eb; }
        .header { background: linear-gradient(135deg, #064e3b 0%, #047857 100%); padding: 32px 24px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
        .header p { margin: 6px 0 0 0; font-size: 13px; color: #a7f3d0; }
        .body { padding: 32px 28px; line-height: 1.6; }
        .greeting { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 12px; }
        .btn-container { text-align: center; margin: 30px 0; }
        .btn { display: inline-block; background: #047857; color: #ffffff !important; text-decoration: none; font-size: 14px; font-weight: 700; padding: 14px 32px; border-radius: 12px; box-shadow: 0 4px 10px rgba(4,120,87,0.3); }
        .btn:hover { background: #065f46; }
        .note { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 14px 18px; border-radius: 12px; font-size: 13px; color: #166534; margin: 24px 0; }
        .footer { padding: 20px 28px; background: #f9fafb; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; text-align: center; }
        .link-alt { word-break: break-all; font-size: 11px; color: #047857; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌿 MANGROVE EXPLORER</h1>
            <p>Portal Sistem Pengawasan Ekowisata</p>
        </div>
        <div class="body">
            <div class="greeting">Halo, {{ $user->name }}</div>
            <p>Kami menerima permintaan untuk mengatur ulang kata sandi (reset password) akun Petugas / Admin Anda di <strong>Mangrove Explorer</strong>.</p>
            <p>Untuk memverifikasi identitas Anda dan mengganti kata sandi, silakan klik tombol di bawah ini:</p>
            
            <div class="btn-container">
                <a href="{{ $resetUrl }}" target="_blank" class="btn">Atur Ulang Kata Sandi Saya</a>
            </div>

            <div class="note">
                ⏱️ <strong>Batas Waktu:</strong> Tautan verifikasi ini hanya berlaku selama <strong>60 menit</strong> sejak email ini dikirimkan.
            </div>

            <p style="font-size: 13px; color: #6b7280;">Jika tombol di atas tidak berfungsi, salin dan tempelkan tautan berikut ke peramban (browser) Anda:</p>
            <p><a href="{{ $resetUrl }}" class="link-alt">{{ $resetUrl }}</a></p>

            <p style="font-size: 12px; color: #9ca3af; margin-top: 24px; border-top: 1px dashed #e5e7eb; pt-3;">
                *Jika Anda tidak pernah meminta pengaturan ulang kata sandi ini, abaikan email ini. Akun Anda tetap aman.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Mangrove Explorer — Kawasan Ekowisata & Konservasi. Seluruh Hak Cipta Dilindungi.
        </div>
    </div>
</body>
</html>
