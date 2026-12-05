@extends('admin.layout')

@section('title', 'Tambah Rute Baru')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">➕ Tambah Rute Baru</h1>
        <a href="{{ route('admin.routes') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali</a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm" role="alert">
            <p class="font-bold mb-1">⚠️ Gagal menyimpan rute baru:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form id="form-create-route" action="{{ route('admin.routes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Rute (Unik)</label>
                    <input type="text" name="code" placeholder="Contoh: R-EKSPLORASI" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Rute</label>
                    <input type="text" name="name" placeholder="Contoh: Rute Eksplorasi" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                        <option value="edukasi">Edukasi</option>
                        <option value="riset">Riset</option>
                        <option value="ekologi">Ekologi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kesulitan</label>
                    <select name="difficulty" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                        <option value="easy">Mudah</option>
                        <option value="medium">Sedang</option>
                        <option value="hard">Sulit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak (meter)</label>
                    <input type="number" name="distance_m" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Waktu (menit)</label>
                    <input type="number" name="est_minutes" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>
            </div>

            <!-- Upload Foto Rute -->
            <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">📸 Foto Utama (Cover) Rute</label>
                    <p class="text-xs text-gray-500 mb-2">Unggah 1 foto utama rute (Format: JPG, PNG, WEBP, maks 5MB). Akan langsung tampil di aplikasi pengunjung dan admin.</p>
                    <div class="flex items-center gap-4">
                        <input type="file" name="cover_image" id="cover_image" accept="image/*"
                            onchange="previewRouteImage(this)"
                            class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer">
                        <div id="image-preview-container" class="hidden">
                            <img id="image-preview" src="" alt="Pratinjau Foto" class="w-24 h-16 object-cover rounded-lg border shadow-sm">
                        </div>
                    </div>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">🖼️ Tambah Foto Galeri / Slideshow (Opsional)</label>
                    <p class="text-xs text-gray-500 mb-2">Jika memasukkan beberapa foto, tampilan akan bergeser otomatis secara berulang setiap 3 detik.</p>
                    <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                        class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700"></textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('admin.routes') }}" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 font-semibold">
                    Simpan Rute
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewRouteImage(input) {
    const previewContainer = document.getElementById('image-preview-container');
    const preview = document.getElementById('image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.classList.add('hidden');
    }
}
</script>
@endsection