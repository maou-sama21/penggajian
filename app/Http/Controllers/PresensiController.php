<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function index()
    {
        $presensis = Presensi::where('user_id', auth()->id())->latest()->get();
        return view('presensi.index', compact('presensis'));
    }

public function showForm()
{
    $user = auth()->user();
    $today = now()->toDateString();

    $sudahPresensi = Presensi::where('user_id', $user->id)
        ->whereDate('tanggal', $today)
        ->exists();


    $qrData = json_encode([
        'user_id' => $user->id,
        'timestamp' => now()->toIso8601String()
    ]);

    if ($user->role === 'sales') {
        return view('presensi.sales', compact('qrData'));
    } elseif ($user->role === 'staff') {
        return view('presensi.staff', compact('qrData'));
    } else {
        abort(403, 'Unauthorized');
    }
}



    public function store(Request $request)
    {
        $data = $request->validate([
            'photo_data' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'waktu_presensi' => 'required|date',
        ]);

        // Simpan foto ke folder
        $folderPath = public_path('foto');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        $filename = 'foto_' . time() . '.jpg';
        $photoData = explode(",", $data['photo_data']);
        if (count($photoData) == 2) {
            file_put_contents($folderPath . '/' . $filename, base64_decode($photoData[1]));
        } else {
            return back()->with('error', 'Format foto tidak valid!');
        }

        // QR data
        $qrGenerated = json_encode([
            'user_id' => auth()->id(),
            'timestamp' => now()->toIso8601String()
        ]);

        // Simpan presensi ke database
        Presensi::create([
            'user_id' => auth()->id(),
            'tanggal' => now()->toDateString(),
            'qr_data' => $qrGenerated,
            'photo_path' => $filename,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'waktu_presensi' => Carbon::parse($data['waktu_presensi'])->format('Y-m-d H:i:s'),
            'valid' => true,
        ]);

        $user = auth()->user();
    if ($user->role === 'sales') {
        return redirect('/sales/laporan')->with('success', 'Presensi berhasil!');
    }
        elseif ($user->role === 'staff') {
            return redirect('/presensi/foto')->with('success', 'Presensi berhasil!');
        
} else {
    return redirect('/')->with('error', 'Role tidak dikenali.');
}

    }
}
