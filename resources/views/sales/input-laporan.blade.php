@extends('layouts.salesdashboard')

@section('content')
<div class="w-full px-4 md:px-8 mt-6">
    <div class="max-w-2xl w-full mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4 text-gray-700">📝 Tambah Laporan Penjualan</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                <ul class="text-sm list-disc pl-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1 text-sm text-gray-600">Nama Toko</label>
                <input type="text" name="nama_toko" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300" required>
            </div>
            <div>
                <label class="block mb-1 text-sm text-gray-600">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300"></textarea>
            </div>
            <div>
                <label class="block mb-1 text-sm text-gray-600">Pencapaian (Rp)</label>
                <input type="number" name="pencapaian" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300" required>
            </div>
            <div>
                <label class="block mb-1 text-sm text-gray-600">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300" value="{{ now()->toDateString() }}" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition font-semibold">
                💾 Simpan Laporan
            </button>
        </form>
    </div>
</div>
@endsection
