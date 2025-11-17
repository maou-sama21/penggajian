<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="flex h-screen">

        @auth
        {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow-md">
            <div class="px-6 py-4 font-bold text-lg border-b">
                HR App
            </div>
            <nav class="mt-4 space-y-2 px-4 text-sm font-medium">
                <a href="{{ url('/dashboard') }}"
                   class="block py-2 px-4 rounded hover:bg-gray-200 {{ request()->is('dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
                    🏠 Dashboard
                </a>
                <a href="{{ url('/karyawan') }}"
                   class="block py-2 px-4 rounded hover:bg-gray-200 {{ request()->is('karyawan') ? 'bg-gray-200 font-semibold' : '' }}">
                    👥 Data Karyawan
                </a>
                <a href="{{ url('/target-sales') }}"
                   class="block py-2 px-4 rounded hover:bg-gray-200 {{ request()->is('target-sales') ? 'bg-gray-200 font-semibold' : '' }}">
                    🎯 Target Sales
                </a>
                <a href="{{ route('hr.laporan.sales') }}" class="block py-2 px-4 hover:bg-gray-100">
                    📊 Laporan Sales
                </a>
                <a href="{{ route('hr.notifikasi') }}" class="block px-4 py-2 hover:bg-gray-100">
    <span class="inline-block mr-2">🔔</span> Notifikasi Karyawan
</a>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                            class="w-full text-left text-red-600 hover:text-red-800 py-2 px-4 rounded">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>
        @endauth

        {{-- Main Content --}}
        <div class="flex-1 overflow-y-auto p-6 {{ auth()->check() ? '' : 'flex items-center justify-center' }}">
            @yield('content')
        </div>

    </div>
</body>
</html>
