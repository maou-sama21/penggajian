@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
            🔔 Kirim Notifikasi
        </h2>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('hr.kirimNotifikasi') }}" method="POST" class="space-y-5" onsubmit="return confirmSend()">
            @csrf

            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Kepada (Sales/Staff):
                </label>
                <select name="user_id" id="user_id" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @foreach ($users as $user)
                        @if ($user->role !== 'hr')
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ ucfirst($user->role) }})</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pesan" class="block text-sm font-medium text-gray-700 mb-1">
                    Pesan Notifikasi:
                </label>
                <input type="text" name="pesan" id="pesan" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan pesan notifikasi...">
            </div>

            <div class="text-right">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-md transition duration-300">
                    Kirim Notifikasi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript Konfirmasi --}}
<script>
    function confirmSend() {
        return confirm('Apakah Anda yakin ingin mengirim notifikasi ini?');
    }
</script>
@endsection
