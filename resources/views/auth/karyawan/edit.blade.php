@extends('layouts.app')

@section('content')
<div class="w-full flex justify-center py-10">
    <div class="w-full max-w-4xl bg-white p-8 rounded-2xl shadow-md border">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4 flex items-center gap-2">
            <span class="text-yellow-500 text-3xl">✏️</span> Edit Karyawan
        </h2>

        <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ $karyawan->name }}" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ $karyawan->username }}" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bank</label>
                <input type="text" name="bank_name" value="{{ $karyawan->bank_name }}" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No Rekening</label>
                <input type="text" name="bank_number" value="{{ $karyawan->bank_number }}" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3">
                    <option value="staff" {{ $karyawan->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="sales" {{ $karyawan->role == 'sales' ? 'selected' : '' }}>Sales</option>
                </select>
            </div>

            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('karyawan.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg flex items-center gap-2">
                    💾 Update Karyawan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
