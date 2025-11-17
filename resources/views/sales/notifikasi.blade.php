@extends('layouts.salesdashboard')

@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">🔔 Notifikasi Aktivitas</h2>

    @if ($notifikasi->isEmpty())
        <div class="bg-white p-6 rounded shadow text-gray-600 text-center">
            Belum ada notifikasi tercatat.
        </div>
    @else
        <div class="bg-white rounded shadow overflow-hidden">
            <ul>
                @foreach ($notifikasi as $log)
                    <li class="p-4 border-b">
                        📩 {{ $log->properties['pesan'] ?? '-' }} <br>
                        <small class="text-gray-500">dikirim oleh {{ $log->causer->name ?? 'HR' }} pada {{ $log->created_at->format('d-m-Y H:i') }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
