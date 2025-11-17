@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Dashboard Sales</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('presensi.foto') }}" class="bg-blue-500 text-white p-4 rounded shadow hover:bg-blue-600">
            📸 Absen dengan Foto (QR)
        </a>
        <a href="{{ route('sales.form') }}" class="bg-green-500 text-white p-4 rounded shadow hover:bg-green-600">
            📝 Laporan Sales
        </a>
        <a href="{{ route('target-sales.index') }}" class="bg-yellow-500 text-white p-4 rounded shadow hover:bg-yellow-600">
            🎯 Target Sales
        </a>
    </div>
@endsection
