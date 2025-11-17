<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Admin</h2>
    </x-slot>

    <div class="py-6 px-4">
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-lg font-bold mb-4">Transaksi Keuangan</h3>
            <p class="mb-4 text-gray-600">
                Admin hanya dapat melakukan transaksi ke rekening staff. Perubahan data hanya bisa dilakukan atas persetujuan HR.
            </p>

            <a href="{{ route('transaksi.bayar') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                💳 Lakukan Transaksi
            </a>
        </div>
    </div>
</x-app-layout>
