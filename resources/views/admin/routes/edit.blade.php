@extends('admin.layout')

@section('title', 'Edit Rute')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Rute: {{ $route->name }}</h1>
        <a href="{{ route('admin.routes') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Daftar Rute</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm" role="alert">
            <p class="font-bold mb-1">⚠️ Gagal menyimpan perubahan rute:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form id="form-edit-route" action="{{ route('admin.routes.update', $route->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Rute</label>
                    <input type="text" name="name" value="{{ old('name', $route->name) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak (meter)</label>
                    <input type="number" name="distance_m" value="{{ old('distance_m', $route->distance_m) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Waktu (menit)</label>
                    <input type="number" name="est_minutes" value="{{ old('est_minutes', $route->est_minutes) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">
                        <option value="published" {{ old('status', $route->status) == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $route->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            </div>

            <!-- Upload Foto Utama (Cover) Rute -->
            <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📸 Foto Utama (Cover) Rute</label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-3">
                        @if($route->cover_url)
                            <div class="relative group">
                                <p class="text-xs text-gray-500 mb-1 font-medium">Foto Utama Saat Ini (Tetap Tersimpan):</p>
                                <img src="{{ $route->cover_url }}" alt="{{ $route->name }}" class="w-36 h-24 object-cover rounded-lg border shadow-sm">
                            </div>
                        @endif
                        <div id="image-preview-container" class="hidden">
                            <p class="text-xs text-green-700 mb-1 font-semibold">Pratinjau Pengganti Foto Utama:</p>
                            <img id="image-preview" src="" alt="Pratinjau Baru" class="w-36 h-24 object-cover rounded-lg border-2 border-green-500 shadow-sm">
                        </div>
                    </div>
                    <input type="file" name="cover_image" id="cover_image" accept="image/*"
                        onchange="previewRouteImage(this)"
                        class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika ingin mempertahankan foto utama saat ini (Format: JPG, PNG, WEBP, maks 5MB).</p>
                </div>

                <!-- Galeri Tambahan (Tambah Gambar Baru Tanpa Mengganti Gambar Lama) -->
                <div class="pt-4 border-t border-gray-200">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">🖼️ Tambah Gambar Baru ke Galeri Rute</label>
                    <p class="text-xs text-gray-500 mb-3">Gambar yang ditambahkan di sini akan <strong>digabungkan</strong> dengan gambar lama (tidak mengganti foto utama). Anda bisa memilih beberapa gambar sekaligus.</p>

                    @php
                        $existingGallery = is_array($route->gallery_images) ? $route->gallery_images : [];
                    @endphp
                    @if(count($existingGallery) > 0)
                        <div class="mb-3">
                            <p class="text-xs font-medium text-gray-600 mb-2">Galeri Foto Saat Ini ({{ count($existingGallery) }} foto tambahan — aktifkan "Jadikan Utama" untuk mengganti foto utama, atau centang "Hapus"):</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                                @foreach($existingGallery as $imgUrl)
                                    <div class="relative rounded-lg overflow-hidden border border-gray-200 bg-white shadow-xs">
                                        <img src="{{ $imgUrl }}" alt="Galeri Rute" class="w-full h-20 object-cover">
                                        <div class="p-1.5 bg-gray-50 border-t border-gray-100 space-y-1 text-[11px]">
                                            <label class="flex items-center gap-1.5 text-emerald-700 font-semibold cursor-pointer">
                                                <input type="radio" name="set_main_image" value="{{ $imgUrl }}" class="text-emerald-600 focus:ring-emerald-500">
                                                <span>⭐ Jadikan Utama</span>
                                            </label>
                                            <label class="flex items-center gap-1.5 text-red-600 font-medium cursor-pointer">
                                                <input type="checkbox" name="remove_gallery[]" value="{{ $imgUrl }}" class="rounded text-red-600 focus:ring-red-500">
                                                <span>🗑️ Hapus</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                        onchange="previewGalleryImages(this)"
                        class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                    <div id="gallery-preview-container" class="hidden mt-3 grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3"></div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-700">{{ old('description', $route->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('admin.routes') }}" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 transition-colors font-semibold">
                    Simpan Perubahan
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

function previewGalleryImages(input) {
    const container = document.getElementById('gallery-preview-container');
    container.innerHTML = '';
    if (input.files && input.files.length > 0) {
        container.classList.remove('hidden');
        Array.from(input.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'rounded-lg overflow-hidden border-2 border-emerald-400 bg-white shadow-xs';
                div.innerHTML = `<img src="${e.target.result}" class="w-full h-20 object-cover"><div class="p-1 text-[10px] text-emerald-700 font-semibold text-center bg-emerald-50">Foto Baru</div>`;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    } else {
        container.classList.add('hidden');
    }
}
</script>
@endsection