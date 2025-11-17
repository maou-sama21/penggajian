@extends('layouts.salesdashboard')

@section('content')
<div class="w-full px-4 md:px-8 mt-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-2">
        <h1 class="text-xl md:text-2xl font-semibold text-gray-800">📊 Laporan Penjualan</h1>
        <a href="{{ route('sales.form') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm md:text-base">
            + Tambah Laporan
        </a>
    </div>

    @if($laporan->isEmpty())
        <p class="text-gray-500">Tidak ada data laporan.</p>
    @else
        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-[600px] w-full text-sm text-gray-700">
                <thead class="bg-blue-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left whitespace-nowrap">#</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Nama Toko</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Keterangan</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Jumlah Terjual</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $index => $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $item->nama_toko }}</td>
                        <td class="px-4 py-3">{{ $item->keterangan ?? '-' }}</td>
                        <td class="px-4 py-3 font-bold text-green-600">
    Rp {{ number_format($item->pencapaian, 0, ',', '.') }}
</td>

                        <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
