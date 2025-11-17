@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-8 px-4 md:px-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Target dan Statistik Penjualan</h1>
                <p class="text-gray-500 text-sm">Pantau kinerja penjualan dan pencapaian target staff.</p>
            </div>
            <a href="{{ route('target-sales.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow">
                + Tambah Target
            </a>
        </div>

        <!-- Filter Bulan & Tahun -->
        <form method="GET" action="" class="mb-6 bg-white p-4 rounded-lg shadow flex gap-4 flex-wrap">

            <!-- Filter Bulan -->
            <div>
                <label class="text-sm text-gray-600">Bulan</label>
                <select name="bulan" class="border rounded-lg px-3 py-2">
                    <option value="">Semua Bulan</option>
                    @foreach($bulanList as $bln)
                        <option value="{{ $bln }}" {{ request('bulan') == $bln ? 'selected' : '' }}>
                            {{ ucfirst($bln) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tahun -->
            <div>
                <label class="text-sm text-gray-600">Tahun</label>
                <select name="tahun" class="border rounded-lg px-3 py-2">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $th)
                        <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>
                            {{ $th }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                    Filter
                </button>
            </div>
        </form>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($targets as $target)
                @php
                    $realSales = $target->sales_amount ?? 0; 
                    $targetAmount = $target->target;
                    $percent = $targetAmount > 0 ? round(($realSales / $targetAmount) * 100) : 0;
                    $statusColor = $percent >= 100 ? 'text-green-600' : 'text-red-600';
                @endphp

                <div class="bg-white rounded-xl shadow p-5">
                    <div class="mb-3">
                        <h2 class="text-lg font-semibold text-gray-800">{{ $target->user->name }}</h2>
                        <p class="text-sm text-gray-500">Bulan: {{ $target->bulan }}</p>

                        <p class="text-sm text-gray-500">
                            Tahun: {{ $target->tahun ?? $target->created_at->format('Y') }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Target: <strong>Rp {{ number_format($target->target, 0, ',', '.') }}</strong>
                        </p>
                    </div>

                    <div class="border-t pt-3 text-sm">
                        <p class="text-gray-600">Penjualan Aktual:</p>
                        <p class="font-medium text-blue-600">Rp {{ number_format($realSales, 0, ',', '.') }}</p>

                        <div class="mt-2">
                            <p class="text-gray-600">Pencapaian:</p>
                            <p class="font-bold {{ $statusColor }}">{{ $percent }}%</p>

                            <div class="w-full bg-gray-200 rounded-full h-2.5 mt-1">
                                <div class="bg-{{ $percent >= 100 ? 'green' : 'red' }}-500 h-2.5 rounded-full"
                                     style="width: {{ $percent > 100 ? 100 : $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('target-sales.edit', $target->id) }}"
                           class="flex-1 text-center bg-yellow-400 hover:bg-yellow-500 text-white text-sm py-1.5 rounded-lg font-medium">
                            Edit
                        </a>

                        <form action="{{ route('target-sales.destroy', $target->id) }}" 
                              method="POST" class="flex-1"
                              onsubmit="return confirm('Yakin ingin menghapus target ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full text-center bg-red-500 hover:bg-red-600 text-white text-sm py-1.5 rounded-lg font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            @endforeach
        </div>
    </div>
</div>
@endsection
