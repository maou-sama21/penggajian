@extends('layouts.salesdashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Hai, {{ Auth::user()->name }} 👋</h1>
    <p class="text-gray-600 mt-1">Berikut ringkasan aktivitas dan pencapaian kamu bulan ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Target Penjualan -->
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">🎯 Target Penjualan</h2>
        <p class="text-3xl font-bold text-blue-600">
    Rp{{ number_format($targetBulanIni ?? 0, 0, ',', '.') }}
</p>
        <p class="text-sm text-gray-500 mt-1">Target bulan ini</p>
    </div>

    <!-- Capaian Penjualan -->
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">📈 Capaian</h2>
        <p class="text-3xl font-bold text-green-600">
            Rp{{ number_format($tercapaiBulanIni ?? 0, 0, ',', '.') }}
        </p>
        <p class="text-sm text-gray-500 mt-1">Penjualan tercapai</p>
    </div>

    <!-- Selisih -->
    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
        <h2 class="text-lg font-semibold text-gray-700 mb-2">📉 Selisih</h2>
        @php
            $selisih = ($targetBulanIni ?? 0) - ($tercapaiBulanIni ?? 0);
            $selisihColor = $selisih > 0 ? 'text-red-600' : 'text-green-600';
        @endphp
        <p class="text-3xl font-bold {{ $selisihColor }}">
            Rp{{ number_format($selisih, 0, ',', '.') }}
        </p>
        <p class="text-sm text-gray-500 mt-1">Sisa target penjualan</p>
    </div>
</div>

<!-- CTA atau Quick Access -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('sales.form') }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-6 py-4 flex items-center justify-between transition shadow-md">
        <div>
            <h3 class="text-lg font-semibold">📋 Buat Laporan Hari Ini</h3>
            <p class="text-sm text-blue-100">Isi form laporan penjualan harian.</p>
        </div>
        <span class="text-white text-xl">➕</span>
    </a>

    <a href="{{ route('sales.laporan') }}" class="bg-gray-800 hover:bg-gray-900 text-white rounded-xl px-6 py-4 flex items-center justify-between transition shadow-md">
        <div>
            <h3 class="text-lg font-semibold">📊 Lihat Riwayat Laporan</h3>
            <p class="text-sm text-gray-300">Pantau perkembangan hasil kerja kamu.</p>
        </div>
        <span class="text-white text-xl">➡️</span>
    </a>
</div>
@endsection
