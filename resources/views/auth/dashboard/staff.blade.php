    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Staff</h2>
    </x-slot>

    <div class="py-6 px-4 space-y-6">
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-lg font-bold mb-2">Presensi</h3>
            <p class="text-gray-600 mb-4">Silakan absen dengan upload foto bukti kehadiran.</p>
            <a href="{{ route('presensi.foto') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                📸 Absen Sekarang
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-600 hover:bg-red-100 px-4 py-2 rounded mt-4">
                    🚪 Logout
                </button>
            </form>
        </div>
    </div>
