@extends('layouts.salesdashboard')

@section('content')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Edit Profil</h1>

        @if (session('status') === 'profile-updated')
            <div class="mb-4 p-3 bg-green-100 text-green-800 border border-green-300 rounded">
                Profil berhasil diperbarui!
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 border border-red-300 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block font-medium mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200" required>
            </div>

            <div>
                <label for="username" class="block font-medium mb-1">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200" required>
            </div>

            <div>
                <label for="bank_name" class="block font-medium mb-1">Nama Bank</label>
                <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name', $user->bank_name) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label for="bank_number" class="block font-medium mb-1">Nomor Rekening</label>
                <input type="text" name="bank_number" id="bank_number" value="{{ old('bank_number', $user->bank_number) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div class="pt-2 border-t mt-6">
                <p class="font-semibold text-gray-700 mb-3">Ubah Password (opsional)</p>

                <label for="password" class="block font-medium mb-1">Password Baru</label>
                <input type="password" name="password" id="password"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200"
                    autocomplete="new-password">

                <label for="password_confirmation" class="block font-medium mt-4 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div class="pt-4 text-right">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
