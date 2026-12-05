<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminManagementController extends Controller
{
    /**
     * Menampilkan daftar admin dan staf pengelola
     */
    public function indexWeb(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = User::with('role')
            ->whereHas('role', function ($q) {
                $q->whereIn('code', ['super_admin', 'admin', 'ranger']);
            })
            ->when($search, function ($q) use ($search) {
                $escaped = addcslashes((string) $search, '%_\\');
                $q->where(function ($sub) use ($escaped) {
                    $sub->where('name', 'like', "%{$escaped}%")
                        ->orWhere('email', 'like', "%{$escaped}%")
                        ->orWhere('phone', 'like', "%{$escaped}%");
                });
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('created_at', 'desc');

        $admins = $query->paginate(15)->withQueryString();
        $adminRole = Role::where('code', 'admin')->first();

        return view('admin.admins.index', compact('admins', 'adminRole', 'search', 'status'));
    }

    /**
     * Menyimpan akun admin baru
     */
    public function storeWeb(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'status' => ['nullable', 'in:active,suspended'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'phone.unique' => 'Nomor telepon ini sudah terdaftar di akun lain.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $adminRole = Role::where('code', 'admin')->firstOrFail();

        User::create([
            'uuid' => (string) Str::uuid(),
            'role_id' => $adminRole->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('admin.admins')->with('success', 'Akun admin baru berhasil ditambahkan!');
    }

    /**
     * Memperbarui data akun admin
     */
    public function updateWeb(Request $request, $id)
    {
        $user = User::with('role')->findOrFail($id);
        $actorRoleCode = auth()->user()?->role?->code;

        if (!$user->role || !in_array($user->role->code, ['super_admin', 'admin', 'ranger'], true)) {
            abort(403, 'Target akun bukan merupakan staf pengelola.');
        }

        if ($user->role->code === 'super_admin' && $actorRoleCode !== 'super_admin') {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak memiliki izin mengubah akun Super Admin.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:25', 'unique:users,phone,' . $user->id],
            'status' => ['required', 'in:active,suspended'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.unique' => 'Nomor telepon ini sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Pencegahan: User yang sedang login tidak boleh menonaktifkan akun sendiri
        if (auth()->id() == $user->id && $validated['status'] === 'suspended') {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak dapat menonaktifkan status akun Anda sendiri yang sedang aktif.');
        }

        $adminRole = Role::where('code', 'admin')->firstOrFail();

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role_id' => $adminRole->id,
            'status' => $validated['status'],
        ];

        // Jika password diisi, update password
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.admins')->with('success', "Data admin '{$user->name}' berhasil diperbarui!");
    }

    /**
     * Mengaktifkan / Menangguhkan status admin
     */
    public function toggleStatusWeb($id)
    {
        $user = User::with('role')->findOrFail($id);
        $actorRoleCode = auth()->user()?->role?->code;

        if (!$user->role || !in_array($user->role->code, ['super_admin', 'admin', 'ranger'], true)) {
            abort(403, 'Target akun bukan merupakan staf pengelola.');
        }

        if ($user->role->code === 'super_admin' && $actorRoleCode !== 'super_admin') {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak memiliki izin mengubah status Super Admin.');
        }

        if (auth()->id() == $user->id) {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        $newStatus = ($user->status === 'active') ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        $statusText = $newStatus === 'active' ? 'diaktifkan' : 'ditangguhkan';
        return redirect()->route('admin.admins')->with('success', "Status akun '{$user->name}' berhasil {$statusText}.");
    }

    /**
     * Menghapus akun admin
     */
    public function destroyWeb($id)
    {
        $user = User::with('role')->findOrFail($id);
        $actorRoleCode = auth()->user()?->role?->code;

        if (!$user->role || !in_array($user->role->code, ['super_admin', 'admin', 'ranger'], true)) {
            abort(403, 'Target akun bukan merupakan staf pengelola.');
        }

        if ($user->role->code === 'super_admin' && $actorRoleCode !== 'super_admin') {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak memiliki izin menghapus akun Super Admin.');
        }

        // Pencegahan: Jangan izinkan menghapus diri sendiri
        if (auth()->id() == $user->id) {
            return redirect()->route('admin.admins')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.admins')->with('success', "Akun admin '{$userName}' berhasil dihapus dari sistem.");
    }
}
