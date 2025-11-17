@extends('layouts.salesdashboard')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-700">Edit Profil</h2>

    @if (session('status') === 'profile-updated')
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            Profil berhasil diperbarui!
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <!-- Nama -->
        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700" for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                class="mt-1 block w-full border-gray-300 rounded shadow-sm" required>
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama Bank -->
        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700" for="bank_name">Nama Bank</label>
            <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name', $user->bank_name) }}"
                class="mt-1 block w-full border-gray-300 rounded shadow-sm">
            @error('bank_name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nomor Rekening -->
        <div class="mb-6">
            <label class="block font-medium text-sm text-gray-700" for="bank_account">Nomor Rekening</label>
            <input type="text" name="bank_account" id="bank_account" value="{{ old('bank_account', $user->bank_account) }}"
                class="mt-1 block w-full border-gray-300 rounded shadow-sm">
            @error('bank_account')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
