@extends('layouts.app') {{-- Sesuaikan layout jika berbeda --}}

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📋 Daftar Karyawan</h1>
        <a href="{{ route('karyawan.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
            ➕ Tambah Karyawan
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow border">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100 text-left text-gray-600">
                <tr>
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">Username</th>
                    <th class="py-3 px-4">Bank</th>
                    <th class="py-3 px-4">No Rekening</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-800">
                @forelse ($karyawans as $karyawan)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 border-b">{{ $karyawan->name }}</td>
                        <td class="py-3 px-4 border-b">{{ $karyawan->username }}</td>
                        <td class="py-3 px-4 border-b">{{ $karyawan->bank_name }}</td>
                        <td class="py-3 px-4 border-b">{{ $karyawan->bank_number }}</td>
                        <td class="py-3 px-4 border-b capitalize">{{ $karyawan->role }}</td>
                        <td class="py-3 px-4 border-b flex space-x-2">
                            <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                               class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-4 text-center text-gray-500">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
