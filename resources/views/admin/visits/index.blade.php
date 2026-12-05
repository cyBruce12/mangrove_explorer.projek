@extends('admin.layout')

@section('title', 'Daftar Kunjungan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">👣 Daftar Kunjungan</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-max">
            <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                <tr>
                    <th class="px-6 py-4">Waktu Check-in</th>
                    <th class="px-6 py-4">Nama Pengunjung</th>
                    <th class="px-6 py-4">Tempat Asal</th>
                    <th class="px-6 py-4">Instansi/Organisasi</th>
                    <th class="px-6 py-4">Tujuan</th>
                    <th class="px-6 py-4">Rute</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($visits as $visit)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $visit->user->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $visit->user->origin_city ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $visit->user->organization ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @php
                            $purpose = $visit->visitPurpose ?? $visit->user?->visitPurpose;
                        @endphp
                        @if($purpose && str_contains(strtolower($purpose->name), 'mancing'))
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                🎣 {{ $purpose->name }}
                            </span>
                        @else
                            {{ $purpose->name ?? '-' }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        @if($visit->route && $visit->route->code === 'R-MANCING')
                            <span class="font-semibold text-amber-800">🎣 {{ $visit->route->name }}</span>
                        @else
                            {{ $visit->route->name ?? 'Belum pilih rute' }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($visit->status === 'completed')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                Selesai
                            </span>
                        @elseif($visit->status === 'in_progress')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 animate-pulse">
                                Menjelajah
                            </span>
                        @elseif($visit->status === 'checked_in')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                Check-In
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                {{ ucfirst($visit->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right text-sm">
                        <a href="/admin/visits/{{ $visit->uuid }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold rounded-lg text-xs transition">
                            <span>Aksi (Detail)</span>
                            <span>&rarr;</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        Belum ada data kunjungan. Pastikan pengunjung sudah melakukan Scan QR.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $visits->links() }}
    </div>
</div>
@endsection