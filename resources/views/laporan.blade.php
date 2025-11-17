@extends('layouts.app')

@section('title', 'Laporan Gaji')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Laporan Gaji Karyawan</h1>

    <table class="min-w-full bg-white shadow-md rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border-b text-left">Nama</th>
                <th class="py-2 px-4 border-b text-left">Bank</th>
                <th class="py-2 px-4 border-b text-left">Absen (%)</th>
                <th class="py-2 px-4 border-b text-left">Total Gaji</th>
                <th class="py-2 px-4 border-b text-left">Slip</th>
                <th class="py-2 px-4 border-b text-left">Status</th>
                <th class="py-2 px-4 border-b text-left">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $item)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $item->nama }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->bank }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->absen }}%</td>
                    <td class="py-2 px-4 border-b">Rp {{ number_format($item->total, 2, ',', '.') }}</td>
                    <td class="py-2 px-4 border-b">
                        @if ($item->slip)
                            <a href="{{ route('penggajian.slip', $item->id) }}" class="text-blue-600 hover:underline">Lihat Slip</a>
                        @else
                            <span class="text-gray-500 italic">Belum dibuat</span>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b">
                        {{ $item->bayar ? 'Lunas' : 'Belum Dibayar' }}
                    </td>
                    <td class="py-2 px-4 border-b">{{ $item->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
