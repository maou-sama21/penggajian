<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body x-data="{ open: false }" class="bg-gray-100 min-h-screen overflow-x-hidden relative">

    <!-- Header (Mobile Only) -->
    <header class="md:hidden flex justify-between items-center bg-white shadow p-4 z-40">
        <div class="text-xl font-bold text-blue-600">SALES PANEL</div>
        <button @click="open = true" class="text-gray-700 text-2xl focus:outline-none">☰</button>
    </header>

    <!-- BACKDROP + MOBILE SIDEBAR -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-30 bg-black bg-opacity-50 md:hidden"
        @click="open = false"
        x-cloak
    >
        <!-- Sidebar floating -->
        <aside 
            class="bg-white w-64 h-full shadow-lg transform transition-transform duration-300"
            @click.stop
            :class="{ '-translate-x-full': !open, 'translate-x-0': open }"
        >
            <div class="p-4 font-bold text-blue-600 text-xl border-b">SALES PANEL</div>
            <nav class="p-4 space-y-2 text-sm text-gray-700 font-medium">
                <a href="{{ route('presensi.foto') }}" class="block px-4 py-2 hover:bg-blue-100 rounded">📅 Absensi</a>
                <a href="{{ route('sales.laporan') }}" class="block px-4 py-2 hover:bg-blue-100 rounded">📊 Laporan</a>
                <a href="{{ route('sales.target') }}" class="block px-4 py-2 hover:bg-blue-100 rounded">🎯 Target</a>
                <a href="{{ route('profile.index') }}" class="block px-4 py-2 hover:bg-blue-100 rounded">👤 Akun Saya</a>
                <a href="{{ route('sales.notifikasi') }}" class="block px-4 py-2 hover:bg-blue-100 rounded">🔔 Notifikasi</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left text-red-600 hover:bg-red-100 px-4 py-2 rounded mt-4">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>
    </div>

    <!-- DESKTOP SIDEBAR -->
    <aside class="hidden md:block fixed top-0 left-0 w-64 h-screen bg-white shadow-md z-20">
        <div class="px-6 py-5 font-bold text-2xl text-blue-600 border-b border-gray-200">
            SALES PANEL
        </div>
        <nav class="flex flex-col p-4 space-y-2 text-sm font-medium text-gray-700">
            <a href="{{ route('presensi.foto') }}" class="flex items-center gap-2 hover:bg-blue-100 px-4 py-2 rounded transition">
                📅 <span>Absensi</span>
            </a>
            <a href="{{ route('sales.laporan') }}" class="flex items-center gap-2 hover:bg-blue-100 px-4 py-2 rounded transition">
                📊 <span>Laporan Sales</span>
            </a>
            <a href="{{ route('sales.target') }}" class="flex items-center gap-2 hover:bg-blue-100 px-4 py-2 rounded transition">
                🎯 <span>Target Penjualan</span>
            </a>
            <a href="{{ route('profile.index') }}" class="flex items-center gap-2 hover:bg-blue-100 px-4 py-2 rounded transition">
                👤 <span>Akun Saya</span>
            </a>
            <a href="{{ route('sales.notifikasi') }}" class="flex items-center gap-2 hover:bg-blue-100 px-4 py-2 rounded transition">
    🔔 <span>Notifikasi</span>
</a>

        </nav>
        <div class="p-4 border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center gap-2 text-left text-red-600 hover:bg-red-100 px-4 py-2 rounded transition">
                    🚪 <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="md:ml-64 p-4 md:p-6 bg-gray-50 min-h-screen">
        @yield('content')
    </main>

</body>
</html>
