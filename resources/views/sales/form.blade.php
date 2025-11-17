@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('sales.submit') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label for="target" class="block">Target Bulan Ini</label>
        <input type="number" name="target" id="target" class="border rounded w-full px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label for="tercapai" class="block">Tercapai</label>
        <input type="number" name="tercapai" id="tercapai" class="border rounded w-full px-3 py-2" required>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Kirim Laporan</button>
</form>
