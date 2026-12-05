@extends('admin.layout')

@section('title', 'Manajemen Rute')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">🗺️ Manajemen Rute</h1>
        <button class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 transition-colors"><a href="{{ route('admin.routes.create') }}" class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 transition-colors">
                + Tambah Rute
            </a>
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                <tr>
                    <th class="px-6 py-4">Foto Rute</th>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Jarak & Durasi</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($routes as $route)
                @php
                    $coverImg = $route->cover_url ?: '/app/img/latar_jalur2.jpeg';
                    $extraGallery = is_array($route->gallery_images) ? $route->gallery_images : [];
                    $allRouteImages = array_values(array_unique(array_filter(array_merge([$coverImg], $extraGallery))));
                    $galleryCount = count($allRouteImages) > 1 ? count($allRouteImages) - 1 : 0;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-20 h-12 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 flex-shrink-0 relative" data-auto-carousel>
                                <div class="flex h-full w-full transition-transform duration-500 ease-in-out" data-carousel-track>
                                    @foreach($allRouteImages as $img)
                                        <img src="{{ $img }}" alt="{{ $route->name }}" class="w-20 h-12 min-w-full object-cover flex-shrink-0">
                                    @endforeach
                                </div>
                                @if(count($allRouteImages) > 1)
                                    <div class="absolute bottom-1 left-1/2 -translate-x-1/2 flex gap-0.5 bg-black/40 px-1 py-0.5 rounded-full" data-carousel-dots>
                                        @foreach($allRouteImages as $idx => $img)
                                            <span class="w-1 h-1 rounded-full {{ $idx === 0 ? 'bg-white' : 'bg-white/40' }}"></span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            @if($galleryCount > 0)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">+{{ $galleryCount }} foto</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $route->code }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-semibold">{{ $route->name }}</td>
                    <td class="px-6 py-4 text-xs text-gray-500">±{{ $route->distance_m }}m • ±{{ $route->est_minutes }} mnt</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $route->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($route->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm">
                        {{-- Tombol Edit --}}
                        <a href="/admin/routes/{{ $route->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline mr-3">Edit</a>

                        {{-- Tombol Hapus dengan Konfirmasi --}}
                        <form action="/admin/routes/{{ $route->id }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus rute {{ $route->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Belum ada rute di database.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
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
@endsection