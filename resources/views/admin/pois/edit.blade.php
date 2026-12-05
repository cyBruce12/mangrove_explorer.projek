@extends('admin.layout')

@section('content')
<div class="space-y-4">
    <h1 class="text-2xl font-bold text-gray-800">Edit POI #{{ $id }}</h1>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-500">Form edit POI akan diisi di sini.</p>
    </div>
    <a href="/admin/pois" class="text-blue-600 hover:underline">← Kembali</a>
</div>
@endsection