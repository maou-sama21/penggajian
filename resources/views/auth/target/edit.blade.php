@extends('layouts.app')

@section('content')
<div class="py-10 px-4 md:px-8">
    <div class="w-full bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">✏️ Edit Target Sales</h2>

        <form action="{{ route('target-sales.update', $target->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Staff -->
            <div>
                <label class="block text-sm text-gray-600 mb-1 font-medium">Staff</label>
                <select name="user_id"
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($staffList as $staff)
                        <option value="{{ $staff->id }}" {{ $target->user_id == $staff->id ? 'selected' : '' }}>
                            {{ $staff->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Bulan dan Tahun -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1 font-medium">Bulan</label>
                    <select name="bulan" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @php
                            $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            $bulanTarget = explode(' ', $target->bulan)[0] ?? '';
                            $tahunTarget = explode(' ', $target->bulan)[1] ?? '';
                        @endphp
                        @foreach($bulanList as $bulan)
                            <option value="{{ $bulan }}" {{ $bulan == $bulanTarget ? 'selected' : '' }}>{{ $bulan }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1 font-medium">Tahun</label>
                    <select name="tahun" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @for($year = now()->year - 5; $year <= now()->year + 5; $year++)
                            <option value="{{ $year }}" {{ $year == $tahunTarget ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <!-- Target -->
            <div>
                <label class="block text-sm text-gray-600 mb-1 font-medium">Target (Rp)</label>
                <input type="number" name="target" value="{{ $target->target }}"
                    class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 10000000">
            </div>

            <!-- Tombol -->
            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('target-sales.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition">← Kembali</a>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-6 rounded-lg shadow-md transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
