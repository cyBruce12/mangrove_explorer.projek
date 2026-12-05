@extends('admin.layout')

@section('title', 'Manajemen Titik POI (Point of Interest)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl flex items-center justify-center text-xl font-bold">
                    📌
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Manajemen Titik POI & QR Code Edukasi</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Informasi default ekosistem dengan QR Code tetap (permanen) untuk discan pengunjung</p>
                </div>
            </div>
        </div>
        <button onclick="bukaModalTambahPoi()"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-4 py-2.5 rounded-xl font-semibold text-xs transition shadow-sm shadow-emerald-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Titik POI Baru
        </button>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
        </div>
    @endif

    <!-- Alert Error Validasi -->
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-semibold shadow-xs">
            <div class="flex items-center gap-2 mb-1">
                <span>⚠️</span>
                <span>Terdapat kesalahan pada input form:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700 text-[11px]">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-[11px] text-gray-400 font-medium">Total Titik POI</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $totalPois }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-[11px] text-emerald-600 font-medium">🌿 Zona Edukasi</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $categoriesCount['edukasi'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-[11px] text-blue-600 font-medium">🌊 Zona Ekologi</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $categoriesCount['ekologi'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-[11px] text-purple-600 font-medium">🔬 Zona Riset</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $categoriesCount['riset'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-[11px] text-rose-600 font-medium">🛡️ Titik Safety</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $categoriesCount['safety'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.pois') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama titik, kode, atau info ekosistem..."
                       class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-gray-50">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <select name="category" onchange="this.form.submit()" class="px-3 py-2 text-xs border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Kategori</option>
                <option value="edukasi" {{ request('category') === 'edukasi' ? 'selected' : '' }}>Edukasi</option>
                <option value="ekologi" {{ request('category') === 'ekologi' ? 'selected' : '' }}>Ekologi</option>
                <option value="riset" {{ request('category') === 'riset' ? 'selected' : '' }}>Riset</option>
                <option value="safety" {{ request('category') === 'safety' ? 'selected' : '' }}>Safety</option>
            </select>
            <button type="submit" class="px-3 py-2 bg-gray-800 text-white text-xs font-semibold rounded-xl hover:bg-gray-700 transition">
                Cari
            </button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('admin.pois') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-gray-700 transition">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Grid POI -->
    @if($pois->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($pois as $poi)
                @php
                    $lat = $poi->location ? $poi->location->latitude : 1.4889;
                    $lng = $poi->location ? $poi->location->longitude : 102.0832;
                    $videoMedia = $poi->media->firstWhere('type', 'video');
                    $audioMedia = $poi->media->firstWhere('type', 'audio');
                    $imageMedia = $poi->media->where('type', 'image')->values();
                    $catColors = [
                        'edukasi' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'ekologi' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'riset'   => 'bg-purple-50 text-purple-700 border-purple-200',
                        'safety'  => 'bg-rose-50 text-rose-700 border-rose-200',
                    ];
                    $badgeStyle = $catColors[$poi->category] ?? 'bg-gray-50 text-gray-700 border-gray-200';
                    $qrPayload = 'MG-POI:' . $poi->code;
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition overflow-hidden flex flex-col">
                    <!-- Cover Image & Auto-Slideshow (Jika > 1 Foto) -->
                    @php
                        $allPoiImages = [];
                        if (!empty($poi->cover_url)) {
                            $allPoiImages[] = $poi->cover_url;
                        }
                        foreach ($imageMedia as $im) {
                            if (!empty($im->url) && !in_array($im->url, $allPoiImages, true)) {
                                $allPoiImages[] = $im->url;
                            }
                        }
                    @endphp
                    <div class="h-44 w-full bg-slate-900 relative overflow-hidden group" data-auto-carousel>
                        @if(count($allPoiImages) > 0)
                            <div class="flex h-full w-full transition-transform duration-500 ease-in-out" data-carousel-track>
                                @foreach($allPoiImages as $imgSrc)
                                    <img src="{{ $imgSrc }}" alt="{{ $poi->name }}" class="w-full min-w-full h-full object-cover flex-shrink-0">
                                @endforeach
                            </div>
                            @if(count($allPoiImages) > 1)
                                <div class="absolute bottom-2 left-3 flex items-center gap-1 bg-black/45 px-2 py-1 rounded-full z-10" data-carousel-dots>
                                    @foreach($allPoiImages as $di => $imgSrc)
                                        <span class="w-1.5 h-1.5 rounded-full {{ $di === 0 ? 'bg-white' : 'bg-white/40' }} transition-colors"></span>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-emerald-800 to-slate-900 text-white/50">
                                <span class="text-4xl mb-1">🌿</span>
                                <span class="text-[10px] tracking-wider uppercase font-semibold text-emerald-200/60">Ekosistem Mangrove</span>
                            </div>
                        @endif

                        <!-- Floating Badges on Image -->
                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border backdrop-blur-md bg-white/90 {{ $badgeStyle }}">
                                {{ ucfirst($poi->category) }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-mono font-bold bg-black/60 backdrop-blur-md text-white border border-white/20">
                                {{ $poi->code }}
                            </span>
                        </div>

                        <!-- Media Indicator Overlay -->
                        <div class="absolute bottom-2 right-2 flex items-center gap-1">
                            @if($imageMedia->count() > 0)
                                <span class="px-2 h-6 rounded-md bg-black/70 backdrop-blur-md text-white flex items-center justify-center text-[10px] font-bold" title="Foto Galeri Tambahan">🖼️ +{{ $imageMedia->count() }}</span>
                            @endif
                            @if($videoMedia)
                                <span class="w-6 h-6 rounded-md bg-black/70 backdrop-blur-md text-white flex items-center justify-center text-xs" title="Tersedia Video">🎥</span>
                            @endif
                            @if($audioMedia)
                                <span class="w-6 h-6 rounded-md bg-black/70 backdrop-blur-md text-white flex items-center justify-center text-xs" title="Tersedia Audio Guide">🎵</span>
                            @endif
                        </div>
                    </div>

                    <!-- Content Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug mb-1">{{ $poi->name }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ $poi->description ?: 'Tidak ada deskripsi singkat untuk titik ekosistem ini.' }}</p>
                            
                            <div class="flex items-center gap-3 text-[11px] text-gray-400 mb-4 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <span class="flex items-center gap-1 text-gray-600 font-mono">
                                    📍 [{{ number_format($lat, 4) }}, {{ number_format($lng, 4) }}]
                                </span>
                                <span class="text-gray-300">•</span>
                                <span class="text-gray-500">Radius: {{ $poi->radius_m }}m</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-2 pt-2 border-t border-gray-100">
                            <!-- Tombol Lihat QR Code Tetap -->
                            <button onclick="tampilkanQrModal('{{ $poi->id }}', '{{ addslashes($poi->name) }}', '{{ $poi->code }}', '{{ $qrPayload }}')"
                                    class="w-full py-2 px-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5">
                                <span>📱 Cetak / Lihat QR Code Statis</span>
                            </button>

                            <div class="flex items-center gap-2">
                                <button onclick="bukaModalEditPoi({{ json_encode([
                                    'id' => $poi->id,
                                    'name' => $poi->name,
                                    'code' => $poi->code,
                                    'category' => $poi->category,
                                    'description' => $poi->description,
                                    'lat' => $lat,
                                    'lng' => $lng,
                                    'radius_m' => $poi->radius_m,
                                    'cover_url' => $poi->cover_url,
                                    'gallery' => $imageMedia->map(fn($m) => ['id' => $m->id, 'url' => $m->url])->values(),
                                    'video_url' => $videoMedia?->url ?? '',
                                    'audio_url' => $audioMedia?->url ?? '',
                                ]) }})"
                                        class="flex-1 py-1.5 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition text-center">
                                    ✏️ Edit
                                </button>
                                <form method="POST" action="{{ route('admin.pois.destroy', $poi->id) }}" onsubmit="return confirm('Hapus titik POI {{ $poi->name }}? QR code di lokasi tidak akan dapat diakses lagi.')" class="flex-none">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="py-1.5 px-3 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-semibold transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pois->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-gray-100 p-12 text-center text-gray-400">
            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-3">
                🌿
            </div>
            <h3 class="font-bold text-gray-700 text-sm">Belum ada Titik POI</h3>
            <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">Klik tombol "+ Tambah Titik POI Baru" di atas untuk menambahkan informasi flora/fauna atau titik penting kawasan mangrove.</p>
        </div>
    @endif
</div>

<!-- ============================================================== -->
<!-- 1. MODAL TAMBAH POI -->
<!-- ============================================================== -->
<div id="modal-tambah-poi" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 my-8">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">🌱</span>
                <h3 class="font-bold text-gray-800 text-base">Tambah Titik POI & QR Statis</h3>
            </div>
            <button onclick="tutupModalTambahPoi()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.pois.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Titik / Spesies <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Pohon Bakau Minyak (Rhizophora apiculata)"
                       class="w-full px-3.5 py-2 text-xs border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kode QR Unik <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" required placeholder="Contoh: POI-01"
                           class="w-full px-3.5 py-2 text-xs font-mono uppercase border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50">
                    <p class="text-[10px] text-gray-400 mt-0.5">Kode statis untuk QR Code tiang.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                        <option value="edukasi">🌿 Edukasi Flora/Fauna</option>
                        <option value="ekologi">🌊 Zona Ekologi & Pasang Surut</option>
                        <option value="riset">🔬 Spot Riset Mangrove</option>
                        <option value="safety">🛡️ Titik Evakuasi / Safety</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi & Penjelasan Ekosistem</label>
                <textarea name="description" rows="3" placeholder="Jelaskan karakteristik, fungsi ekologi, manfaat bagi pesisir, atau informasi menarik lainnya..."
                          class="w-full px-3.5 py-2 text-xs border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Latitude <span class="text-rose-500">*</span></label>
                    <input type="number" step="any" name="lat" id="tambah-lat" required value="1.488907"
                           class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Longitude <span class="text-rose-500">*</span></label>
                    <input type="number" step="any" name="lng" id="tambah-lng" required value="102.083226"
                           class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="border-t border-gray-100 pt-3">
                <p class="text-xs font-bold text-gray-800 mb-2">Konten Multimedia (Video / Gambar / Audio)</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Upload Foto Utama / Cover</label>
                        <input type="file" name="cover_image" accept="image/*"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Tambahkan Beberapa Foto Galeri / Slideshow (Opsional)</label>
                        <input type="file" name="gallery_images[]" accept="image/*" multiple
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Atau URL Gambar (Online)</label>
                        <input type="url" name="cover_url" placeholder="https://..."
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">URL Video Edukasi (YouTube / MP4)</label>
                        <input type="text" name="video_url" placeholder="https://www.youtube.com/watch?v=... atau https://domain.com/video.mp4"
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">URL Panduan Suara (Audio MP3)</label>
                        <input type="text" name="audio_url" placeholder="https://domain.com/audio-guide.mp3"
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="tutupModalTambahPoi()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                    Simpan Titik POI & Buat QR
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- 2. MODAL EDIT POI -->
<!-- ============================================================== -->
<div id="modal-edit-poi" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 my-8">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">✏️</span>
                <h3 class="font-bold text-gray-800 text-base">Edit Titik POI</h3>
            </div>
            <button onclick="tutupModalEditPoi()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <form id="form-edit-poi" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Titik / Spesies <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="edit-name" required
                       class="w-full px-3.5 py-2 text-xs border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kode QR Unik <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" id="edit-code" required
                           class="w-full px-3.5 py-2 text-xs font-mono uppercase border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select name="category" id="edit-category" required class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                        <option value="edukasi">🌿 Edukasi Flora/Fauna</option>
                        <option value="ekologi">🌊 Zona Ekologi & Pasang Surut</option>
                        <option value="riset">🔬 Spot Riset Mangrove</option>
                        <option value="safety">🛡️ Titik Evakuasi / Safety</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi & Penjelasan Ekosistem</label>
                <textarea name="description" id="edit-description" rows="3"
                          class="w-full px-3.5 py-2 text-xs border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-gray-50"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Latitude</label>
                    <input type="number" step="any" name="lat" id="edit-lat" required
                           class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Longitude</label>
                    <input type="number" step="any" name="lng" id="edit-lng" required
                           class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50 focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="border-t border-gray-100 pt-3">
                <p class="text-xs font-bold text-gray-800 mb-2">Konten Multimedia</p>
                <div class="space-y-3">
                    <!-- Foto Cover Utama Saat Ini -->
                    <div id="edit-cover-preview-wrap" class="hidden p-2.5 bg-gray-50 rounded-xl border border-gray-200 flex items-center gap-3">
                        <img id="edit-cover-preview" src="" alt="Cover Saat Ini" class="w-16 h-12 object-cover rounded-lg border">
                        <div class="text-[11px] text-gray-600">
                            <p class="font-bold text-gray-800">Foto Utama Saat Ini (Tetap Tersimpan)</p>
                            <p class="text-[10px] text-gray-500">Foto utama tidak akan hilang saat Anda menambah gambar galeri baru.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Ganti Foto Utama / Cover (Opsional)</label>
                        <input type="file" name="cover_image" accept="image/*"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                    </div>

                    <!-- Tambah Gambar Galeri Baru Tanpa Menghapus Gambar Lama -->
                    <div class="p-3 bg-emerald-50/60 border border-emerald-200 rounded-xl space-y-2">
                        <label class="block text-[11px] font-bold text-emerald-900">🖼️ Tambah Gambar Baru ke Galeri POI (Tidak Menimpa Gambar Lama)</label>
                        <div id="edit-existing-gallery" class="grid grid-cols-3 gap-2"></div>
                        <input type="file" name="gallery_images[]" id="edit-gallery-input" accept="image/*" multiple
                               onchange="previewEditPoiGallery(this)"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                        <div id="edit-poi-gallery-preview" class="hidden grid grid-cols-3 gap-2 pt-1"></div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Atau URL Foto Utama</label>
                        <input type="text" name="cover_url" id="edit-cover-url"
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">URL Video Edukasi (YouTube / MP4)</label>
                        <input type="text" name="video_url" id="edit-video-url"
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">URL Panduan Suara (Audio MP3)</label>
                        <input type="text" name="audio_url" id="edit-audio-url"
                               class="w-full px-3 py-1.5 text-xs border border-gray-200 rounded-xl bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="tutupModalEditPoi()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- 3. MODAL CETAK / LIHAT QR CODE STATIS -->
<!-- ============================================================== -->
<div id="modal-qr-poi" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-gray-200 text-center relative" id="printable-qr-card">
        <button onclick="tutupQrModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>

        <div class="flex items-center justify-center gap-2 mb-2">
            <span class="text-xl">🌿</span>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Mangrove Explorer Dumai</span>
        </div>

        <h3 id="qr-modal-title" class="font-extrabold text-gray-900 text-base mb-1">Pohon Bakau Minyak</h3>
        <p class="text-[11px] text-gray-500 font-mono mb-4">Kode Titik: <strong id="qr-modal-code" class="text-emerald-700">POI-01</strong></p>

        <!-- Wadah Gambar QR Code -->
        <div class="p-4 bg-white rounded-2xl border-2 border-emerald-500 shadow-md inline-block mb-3">
            <img id="qr-modal-img" src="" alt="QR Code POI" class="w-48 h-48 mx-auto object-contain">
        </div>

        <p class="text-[11px] text-gray-600 font-medium px-4 leading-relaxed mb-4">
            📷 <strong>Arahkan Kamera Pintar Mangrove Explorer</strong> ke QR Code ini untuk membuka ensiklopedia, video edukasi, dan panduan suara.
        </p>

        <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl mb-4 text-[10px] text-emerald-800 text-left">
            ℹ️ <strong>Sifat QR Code:</strong> QR ini bersifat <strong>TETAP (Permanen)</strong> dan tidak berubah. Siap dicetak dan dipasang di papan tiang kawasan.
        </div>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="flex-1 py-2 px-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm">
                <span>🖨️ Cetak Placard QR</span>
            </button>
            <button onclick="tutupQrModal()" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalTambahPoi() {
        document.getElementById('modal-tambah-poi').classList.remove('hidden');
    }

    function tutupModalTambahPoi() {
        document.getElementById('modal-tambah-poi').classList.add('hidden');
    }

    function bukaModalEditPoi(poi) {
        document.getElementById('form-edit-poi').action = `/admin/pois/${poi.id}`;
        document.getElementById('edit-name').value = poi.name;
        document.getElementById('edit-code').value = poi.code;
        document.getElementById('edit-category').value = poi.category;
        document.getElementById('edit-description').value = poi.description || '';
        document.getElementById('edit-lat').value = poi.lat;
        document.getElementById('edit-lng').value = poi.lng;
        document.getElementById('edit-cover-url').value = poi.cover_url || '';
        document.getElementById('edit-video-url').value = poi.video_url || '';
        document.getElementById('edit-audio-url').value = poi.audio_url || '';

        const coverWrap = document.getElementById('edit-cover-preview-wrap');
        const coverImg = document.getElementById('edit-cover-preview');
        if (poi.cover_url) {
            coverImg.src = poi.cover_url;
            coverWrap.classList.remove('hidden');
        } else {
            coverWrap.classList.add('hidden');
        }

        const galleryWrap = document.getElementById('edit-existing-gallery');
        const galleryItems = Array.isArray(poi.gallery) ? poi.gallery : [];
        if (galleryItems.length > 0) {
            galleryWrap.innerHTML = galleryItems.map(item => `
                <div class="rounded-lg overflow-hidden border border-emerald-200 bg-white">
                    <img src="${item.url}" class="w-full h-16 object-cover">
                    <div class="px-1.5 py-1 space-y-0.5 text-[10px] bg-gray-50">
                        <label class="flex items-center gap-1 text-emerald-700 font-semibold cursor-pointer">
                            <input type="radio" name="set_main_media_id" value="${item.id}" class="text-emerald-600">
                            <span>⭐ Utama</span>
                        </label>
                        <label class="flex items-center gap-1 text-rose-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_media_ids[]" value="${item.id}" class="rounded text-rose-600">
                            <span>Hapus</span>
                        </label>
                    </div>
                </div>
            `).join('');
        } else {
            galleryWrap.innerHTML = '<p class="col-span-3 text-[10px] text-emerald-700/70 italic">Belum ada foto galeri tambahan. Unggah di bawah untuk menambah foto baru.</p>';
        }

        document.getElementById('edit-gallery-input').value = '';
        const previewEl = document.getElementById('edit-poi-gallery-preview');
        previewEl.innerHTML = '';
        previewEl.classList.add('hidden');

        document.getElementById('modal-edit-poi').classList.remove('hidden');
    }

    function previewEditPoiGallery(input) {
        const container = document.getElementById('edit-poi-gallery-preview');
        container.innerHTML = '';
        if (input.files && input.files.length > 0) {
            container.classList.remove('hidden');
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'rounded-lg overflow-hidden border-2 border-emerald-500 bg-white';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-16 object-cover"><div class="text-[9px] text-center bg-emerald-50 text-emerald-800 font-bold py-0.5">Baru</div>`;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            container.classList.add('hidden');
        }
    }

    function tutupModalEditPoi() {
        document.getElementById('modal-edit-poi').classList.add('hidden');
    }

    function tampilkanQrModal(id, name, code, payload) {
        document.getElementById('qr-modal-title').textContent = name;
        document.getElementById('qr-modal-code').textContent = code;

        // Gunakan Google Charts QR API untuk render QR code beresolusi tinggi langsung
        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(payload)}`;
        document.getElementById('qr-modal-img').src = qrUrl;

        document.getElementById('modal-qr-poi').classList.remove('hidden');
    }

    function tutupQrModal() {
        document.getElementById('modal-qr-poi').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-auto-carousel]').forEach(container => {
            const track = container.querySelector('[data-carousel-track]');
            const slides = track ? track.children : [];
            if (!track || slides.length <= 1) return;

            const dots = container.querySelectorAll('[data-carousel-dots] span');
            let idx = 0;

            setInterval(() => {
                idx = (idx + 1) % slides.length;
                track.style.transform = `translateX(-${idx * 100}%)`;
                dots.forEach((d, di) => {
                    d.classList.toggle('bg-white', di === idx);
                    d.classList.toggle('bg-white/40', di !== idx);
                });
            }, 3000);
        });
    });
</script>
@endpush
