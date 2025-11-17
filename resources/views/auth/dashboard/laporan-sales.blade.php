@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    {{-- LAPORAN AKTIVITAS SALES --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            📊 <span class="ml-2">Laporan Aktivitas Sales</span>
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700 border border-gray-300 rounded">
                <thead class="bg-gray-100 font-semibold text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">No</th>
                        <th class="px-4 py-2 border">Nama Sales</th>
                        <th class="px-4 py-2 border">Tanggal</th>
                        <th class="px-4 py-2 border">Nama Toko</th>
                        <th class="px-4 py-2 border">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 border">{{ $item->user->name ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
<td class="px-4 py-2 border">{{ $item->nama_toko ?? '-' }}</td>

                            <td class="px-4 py-2 border">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 px-4 py-3">Tidak ada data laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DATA PRESENSI SALES --}}
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            📅 <span class="ml-2">Data Presensi Sales</span>
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700 border border-gray-300 rounded">
                <thead class="bg-gray-100 font-semibold text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">Nama Sales</th>
                        <th class="px-4 py-2 border">Tanggal</th>
                        <th class="px-4 py-2 border">Jam Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($presensi as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $item['user']->name ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                            <td class="px-4 py-2 border">
                                {{ isset($item['jam_masuk']) ? \Carbon\Carbon::parse($item['jam_masuk'])->format('H:i:s') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-gray-500">Tidak ada data presensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
