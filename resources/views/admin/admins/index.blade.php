@extends('admin.layout')

@section('title', 'Kelola Pengguna Admin')

@section('content')
<div class="space-y-6">
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <span class="p-1.5 bg-emerald-100 rounded-lg text-emerald-700">✓</span>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <span class="p-1.5 bg-red-100 rounded-lg text-red-700">⚠️</span>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 text-lg">&times;</button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 shadow-sm">
            <p class="text-sm font-bold mb-1">Terdapat kesalahan pengisian data:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5 text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header & Action Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="p-2 bg-emerald-100 text-emerald-700 rounded-xl">🛡️</span>
                Kelola Pengguna Admin
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Kelola akun pengelola, hak akses, dan personel operasional portal kawasan mangrove.
            </p>
        </div>
        <div>
            <button type="button" onclick="openAddModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold shadow-sm transition hover:shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Admin Baru</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
        <form method="GET" action="{{ route('admin.admins') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Cari Admin</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Nama, email, atau nomor telepon..." class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-8 pr-3">
                    <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <!-- Status Filter & Button -->
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                        <option value="">Semua Status</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-xl text-xs sm:text-sm font-semibold transition">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Admin -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-800">Daftar Akun Pengelola & Staf</h3>
            <span class="text-xs text-gray-500">Total: <strong>{{ $admins->total() }}</strong> akun</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max text-xs sm:text-sm">
                <thead class="bg-gray-50/80 border-b border-gray-200 text-[11px] uppercase text-gray-500 font-semibold tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Role / Hak Akses</th>
                        <th class="px-5 py-3.5">No. Kontak</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5">Terakhir Login</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($admins as $admin)
                        @php
                            $isCurrentUser = auth()->id() == $admin->id;
                            $roleCode = $admin->role?->code ?? 'admin';
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors {{ $isCurrentUser ? 'bg-emerald-50/30' : '' }}">
                            <!-- Pengguna Info -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white flex-shrink-0 {{ $roleCode === 'super_admin' ? 'bg-purple-600' : ($roleCode === 'admin' ? 'bg-emerald-600' : 'bg-blue-600') }}">
                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 flex items-center gap-2">
                                            <span>{{ $admin->name }}</span>
                                            @if($isCurrentUser)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    Anda (Sedang Login)
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $admin->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Role / Peran -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <span>🛡️</span> Admin
                                </span>
                            </td>

                            <!-- Kontak -->
                            <td class="px-5 py-4 text-gray-600">
                                {{ $admin->phone ?? '-' }}
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    @if($admin->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Ditangguhkan
                                        </span>
                                    @endif

                                    @if(!$isCurrentUser)
                                        <form method="POST" action="{{ route('admin.admins.toggle-status', $admin->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="{{ $admin->status === 'active' ? 'Tangguhkan Akun' : 'Aktifkan Akun' }}" class="text-[11px] text-gray-400 hover:text-gray-700 underline">
                                                {{ $admin->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>

                            <!-- Terakhir Login -->
                            <td class="px-5 py-4 text-gray-500 text-xs">
                                @if($admin->last_login_at)
                                    <div>{{ \Carbon\Carbon::parse($admin->last_login_at)->translatedFormat('d M Y, H:i') }}</div>
                                    <div class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($admin->last_login_at)->diffForHumans() }}</div>
                                @else
                                    <span class="text-gray-400 italic">Belum pernah login</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                        onclick="openEditModal({{ json_encode([
                                            'id' => $admin->id,
                                            'name' => $admin->name,
                                            'email' => $admin->email,
                                            'phone' => $admin->phone,
                                            'role_id' => $admin->role_id,
                                            'status' => $admin->status,
                                            'is_self' => $isCurrentUser
                                        ]) }})" 
                                        class="p-1.5 text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition" title="Edit Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <!-- Delete Button (Hanya jika bukan diri sendiri) -->
                                    @if(!$isCurrentUser)
                                        <form method="POST" action="{{ route('admin.admins.destroy', $admin->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin \'{{ $admin->name }}\'? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Admin">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-xs">
                                Tidak ada akun admin yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($admins->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $admins->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ==================== MODAL TAMBAH ADMIN ==================== -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 hidden backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <span class="p-1.5 bg-emerald-100 text-emerald-700 rounded-lg">➕</span>
                Tambah Admin Baru
            </h3>
            <button type="button" onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.admins.store') }}" class="space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Rio Ardian" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" required placeholder="nama@mangrove.id" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <!-- No Telepon -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Telepon / WhatsApp (Opsional)</label>
                <input type="text" name="phone" placeholder="08xxxxxxxxxx" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Role (Tetap Admin) -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Peran / Role</label>
                    <input type="text" value="Admin" readonly class="w-full text-xs sm:text-sm border-gray-200 bg-gray-100 text-gray-700 font-semibold rounded-xl py-2 px-3 cursor-not-allowed">
                </div>

                <!-- Status Awal -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Awal</label>
                    <select name="status" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                        <option value="active">Aktif</option>
                        <option value="suspended">Ditangguhkan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-xs sm:text-sm font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition">Simpan Admin</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT ADMIN ==================== -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 hidden backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <span class="p-1.5 bg-blue-100 text-blue-700 rounded-lg">✏️</span>
                Edit Akun Admin
            </h3>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <form id="editForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="editName" required class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="editEmail" required class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <!-- No Telepon -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" id="editPhone" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Role (Tetap Admin) -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Peran / Role</label>
                    <input type="text" value="Admin" readonly class="w-full text-xs sm:text-sm border-gray-200 bg-gray-100 text-gray-700 font-semibold rounded-xl py-2 px-3 cursor-not-allowed">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Akun <span class="text-red-500">*</span></label>
                    <select name="status" id="editStatus" required class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                        <option value="active">Aktif</option>
                        <option value="suspended">Ditangguhkan</option>
                    </select>
                </div>
            </div>

            <!-- Ganti Password Opsional -->
            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 space-y-2">
                <p class="text-xs font-semibold text-gray-700">Ubah Password (Kosongkan jika tidak ingin mengubah):</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <input type="password" name="password" minlength="8" placeholder="Password baru" class="w-full text-xs border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-2.5">
                    </div>
                    <div>
                        <input type="password" name="password_confirmation" minlength="8" placeholder="Ulangi password baru" class="w-full text-xs border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-2.5">
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-xs sm:text-sm font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openEditModal(data) {
        document.getElementById('editForm').action = '/admin/admins/' + data.id;
        document.getElementById('editName').value = data.name || '';
        document.getElementById('editEmail').value = data.email || '';
        document.getElementById('editPhone').value = data.phone || '';
        document.getElementById('editStatus').value = data.status || 'active';

        // Jika mengedit akun sendiri, nonaktifkan opsi suspend
        const statusSelect = document.getElementById('editStatus');
        if (data.is_self) {
            statusSelect.querySelector('option[value="suspended"]').disabled = true;
        } else {
            statusSelect.querySelector('option[value="suspended"]').disabled = false;
        }

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
