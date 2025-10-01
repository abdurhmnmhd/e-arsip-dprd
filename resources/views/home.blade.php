@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Card 1 -->
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-lg font-bold mb-2">📑 Arsip</h2>
        <p class="text-gray-600">Kelola dan lihat arsip yang sudah tersimpan.</p>
    </div>

    <!-- Card 2 -->
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-lg font-bold mb-2">📂 Upload SPJ</h2>
        <p class="text-gray-600">Unggah SPJ baru untuk penatausahaan.</p>
    </div>

    <!-- Card 3 -->
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-lg font-bold mb-2">📜 Riwayat</h2>
        <p class="text-gray-600">Lihat riwayat upload SPJ sebelumnya.</p>
    </div>
</div>
@endsection
