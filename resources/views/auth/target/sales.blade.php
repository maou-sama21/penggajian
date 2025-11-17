{{-- resources/views/auth/target/sales.blade.php --}}
@extends('layouts.salesdashboard')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">Target Penjualan Anda</h2>

    @if($targets->isEmpty())
        <div class="text-gray-500">Belum ada target penjualan.</div>
    @else
        <div class="mb-8 overflow-x-auto">
            <table class="min-w-full text-sm text-left border border-gray-300 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Bulan</th>
                        <th class="px-4 py-2 border">Target</th>
                        <th class="px-4 py-2 border">Capaian</th>
                        <th class="px-4 py-2 border">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($targets as $target)
                        @php
                            $capaian = $target->capaian ?? 0;
                            $persen = $target->target > 0 ? round(($capaian / $target->target) * 100, 2) : 0;
                        @endphp
                        <tr class="border-t">
                            <td class="px-4 py-2 capitalize">{{ $target->bulan }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($target->target, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($capaian, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">
                                <div class="w-full bg-gray-200 rounded-full h-4 mb-1">
                                    <div class="bg-green-500 h-4 rounded-full transition-all duration-300" style="width: {{ min($persen, 100) }}%"></div>
                                </div>
                                <span class="text-xs text-gray-600">{{ $persen }}%</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('targetChart').getContext('2d');

    const targetChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($targets->pluck('bulan')->map(fn($b) => ucfirst($b))) !!},
            datasets: [
                {
                    label: 'Target',
                    data: {!! json_encode($targets->pluck('target')) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Capaian',
                    data: {!! json_encode($targets->pluck('capaian')->map(fn($val) => $val ?? 0)) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
