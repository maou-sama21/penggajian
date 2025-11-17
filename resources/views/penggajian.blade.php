@extends('layouts.app')

@section('title', 'Data Penggajian')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Daftar Gaji Karyawan</h1>

    <table class="min-w-full bg-white shadow-md rounded">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">Nama</th>
                <th class="py-2 px-4 border-b">Bank</th>
                <th class="py-2 px-4 border-b">Absen (%)</th>
                <th class="py-2 px-4 border-b">Total Gaji</th>
                <th class="py-2 px-4 border-b">Status Slip</th>
                <th class="py-2 px-4 border-b">Status Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $item->nama }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->bank }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->absen }}%</td>
                    <td class="py-2 px-4 border-b">Rp {{ number_format($item->total, 2, ',', '.') }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->slip ? 'Sudah' : 'Belum' }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->bayar ? 'Lunas' : 'Belum' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
