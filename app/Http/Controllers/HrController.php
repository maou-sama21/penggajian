<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use App\Models\SalesReport;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class HrController extends Controller
{
    /**
     * Update gaji karyawan.
     */
    public function updateSalary(Request $request, $id)
{
    $request->validate([
        'salary_per_day' => 'required|numeric',
    ]);

    $user = User::findOrFail($id);
    $user->salary_per_day = $request->salary_per_day;

    // Hitung ulang total gaji
    $jumlahHadir = $user->presensi()->count(); // pastikan relasi ada
    $user->salary_per_day = $request->salary_per_day;
$user->save();
    $user->save();

    return redirect()->back()->with('success', 'Gaji dan total berhasil diperbarui.');
}

 
    /**
     * Tampilkan halaman form untuk mengirim notifikasi.
     */
    public function halamanNotifikasi()
    {
        $users = User::all(); // Bisa difilter berdasarkan role jika diperlukan
        return view('auth.dashboard.notifikasi', compact('users'));
    }

    /**
     * Kirim notifikasi ke user terpilih.
     */
    public function kirimNotifikasi(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'pesan' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($validated['user_id']);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->withProperties(['pesan' => $validated['pesan']])
            ->log('Kirim Notifikasi');

        return redirect()->back()->with('success', 'Notifikasi berhasil dikirim!');
    }

    /**
     * Tampilkan laporan sales dan presensi.
     */
    public function laporanSales()
    {
        $laporan = SalesReport::with('user')->get();

        $presensi = Presensi::with('user')
            ->orderBy('waktu_presensi')
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . $item->tanggal;
            })
            ->map(function ($items) {
                return [
                    'user' => $items->first()->user,
                    'tanggal' => $items->first()->tanggal,
                    'jam_masuk' => $items->first()->waktu_presensi,
                    'jam_keluar' => $items->last()->waktu_presensi,
                ];
            });

        return view('auth.dashboard.laporan-sales', compact('laporan', 'presensi'));
    }
}
