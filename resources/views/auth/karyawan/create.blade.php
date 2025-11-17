@extends('layouts.app')

@section('content')
<div class="w-full flex justify-center py-10">
    <div class="w-full max-w-4xl bg-white p-8 rounded-2xl shadow-md border">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4 flex items-center gap-2">
            <span class="text-purple-600 text-4xl">+</span> Tambah Karyawan
        </h2>

        <form action="{{ route('karyawan.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bank</label>
                <input type="text" name="bank_name" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No Rekening</label>
                <input type="text" name="bank_number" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3">
                    <option value="staff">Staff</option>
                    <option value="sales">Sales</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-2 px-3" required>
            </div>

            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('karyawan.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg flex items-center gap-2">
                    💾 Simpan Karyawan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
