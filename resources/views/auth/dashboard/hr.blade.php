@extends('layouts.app')

@section('content')
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            HR Dashboard – Penggajian Karyawan
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- Filter Bulan & Tahun --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <form method="GET" action="{{ route('hr.dashboard') }}" class="flex flex-wrap gap-2">
                @php
                    $bulanList = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                @endphp

                <select name="bulan" class="border rounded px-3 py-2 text-sm text-gray-700">
                    @foreach($bulanList as $num => $name)
                        <option value="{{ $num }}" {{ $num == $bulan ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                <select name="tahun" class="border rounded px-3 py-2 text-sm text-gray-700">
                    @for($year = 2023; $year <= now()->year; $year++)
                        <option value="{{ $year }}" {{ $year == $tahun ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium">Filter</button>
            </form>

            <div class="flex flex-wrap gap-2">
                <form action="{{ route('hr.export.excel') }}" method="GET">
                    <input type="hidden" name="bulan" value="{{ request('bulan', date('m')) }}">
                    <input type="hidden" name="tahun" value="{{ request('tahun', date('Y')) }}">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Export Excel
                    </button>
                </form>
                <button class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-medium">Print</button>
            </div>
        </div>

        {{-- Tabel Slip Gaji --}}
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full text-sm text-left border-collapse">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Bank</th>
                        <th class="px-6 py-3">Gaji/Hari</th>
                        <th class="px-6 py-3">Kehadiran</th>
                        <th class="px-6 py-3">Status Pembayaran</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $user->name }}</td>
                            <td class="px-6 py-4">{{ $user->bank_name }}</td>

                            {{-- Form Gaji per Hari --}}
                            <td class="px-6 py-4">
                                <form action="{{ route('hr.updateSalary', $user->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="salary_per_day" value="{{ $user->salary_per_day }}"
                                        class="border rounded px-2 py-1 w-24 text-sm text-right">
                                    <button type="submit"
                                        class="bg-blue-500 text-white text-xs px-2 py-1 rounded hover:bg-blue-600">Simpan</button>
                                </form>
                            </td>

                            {{-- Absensi --}}
                            <td class="px-6 py-4">
                                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                    <div class="bg-green-500 h-4" style="width: {{ $user->absensi_percent ?? 0 }}%"></div>
                                </div>
                                <small>{{ $user->presensi->count() }} hari</small>
                            </td>

                            {{-- Status Pembayaran --}}
                            <td class="px-6 py-4">
                                @if($user->payment_status == 'belum')
                                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">Belum Bayar</span>
                                @elseif($user->payment_status == 'siap')
                                    <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded">Siap Bayar</span>
                                @else
                                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded">Sudah Bayar</span>
                                @endif
                            </td>

                            {{-- Total Gaji --}}
                            <td class="px-6 py-4">Rp {{ number_format($user->gaji_total, 0, ',', '.') }}</td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4">
                                <button class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded text-xs">Bayar Gaji</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-6">Tidak ada data penggajian untuk ditampilkan.</td>
                        </tr>
                    @endforelse

                   

                </tbody>
            </table>
        </div>
    </div>
@endsection
