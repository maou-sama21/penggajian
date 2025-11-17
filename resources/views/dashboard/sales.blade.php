<h2>Dashboard Sales</h2>

<h3>Target Bulan Ini</h3>
@if ($target)
    <p>Bulan: {{ $target->bulan }}</p>
    <p>Target: Rp{{ number_format($target->target) }}</p>
@else
    <p>Belum ada target bulan ini</p>
@endif

<h3>Laporan Penjualan</h3>
@if ($laporan->count())
    <ul>
        @foreach ($laporan as $item)
            <li>{{ $item->tanggal }} - Tercapai: Rp{{ number_format($item->tercapai) }} dari Target: Rp{{ number_format($item->target) }}</li>
        @endforeach
    </ul>
@else
    <p>Belum ada laporan penjualan</p>
@endif
