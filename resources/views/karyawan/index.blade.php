@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Daftar Karyawan</h1>

    <a href="{{ route('karyawan.create') }}" class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Karyawan</a>

    <table class="min-w-full bg-white shadow-md rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border-b text-left">Nama</th>
                <th class="py-2 px-4 border-b text-left">Email</th>
                <th class="py-2 px-4 border-b text-left">No. HP</th>
                <th class="py-2 px-4 border-b text-left">Jabatan</th>
                <th class="py-2 px-4 border-b text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($karyawan as $item)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $item->nama }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->email }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->telepon }}</td>
                    <td class="py-2 px-4 border-b">{{ $item->jabatan }}</td>
                    <td class="py-2 px-4 border-b space-x-2">
                        <a href="{{ route('karyawan.edit', $item->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
