<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use App\Exports\SlipGajiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;


class DashboardController extends Controller
{
    // Dashboard untuk Admin
    public function admin()
    {
        return view('auth.dashboard.admin', [
            'users' => User::all()
        ]);
    }

    // Dashboard untuk HR
    public function hr(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Ambil user dengan role staff/sales yang sudah presensi dengan foto pada bulan & tahun tertentu
        $users = User::whereIn('role', ['staff', 'sales'])
            ->whereHas('presensi', function ($query) use ($bulan, $tahun) {
                $query->whereMonth('created_at', $bulan)
                      ->whereYear('created_at', $tahun);
            })
            ->with(['presensi' => function ($q) use ($bulan, $tahun) {
                $q->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
            }])
            ->get();

        // Hitung absensi dan total gaji untuk setiap user
        foreach ($users as $user) {
            $jumlahHadir = $user->presensi->count();
            $totalHari = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

            $user->absensi_percent = $totalHari > 0 ? round(($jumlahHadir / $totalHari) * 100) : 0;

            // Logika simulasi gaji (misal: 100_000 per hari hadir)
            $user->gaji_total = $jumlahHadir * 100000;

            // Status pembayaran dummy, ubah sesuai implementasi riil
            $user->payment_status = 'siap'; // atau 'belum', 'sudah' nanti bisa pakai tabel transaksi
        }

        return view('auth.dashboard.hr', compact('users', 'bulan', 'tahun'));
    }

    // Dashboard untuk Staff
    public function staff()
    {
        return view('auth.dashboard.staff');
    }

    // Ekspor Laporan Gaji ke Excel
    public function exportExcel(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        return Excel::download(
            new SlipGajiExport($bulan, $tahun),
            'slip_gaji_' . $bulan . '_' . $tahun . '.xlsx'
        );
    }

    public function updateSalary(Request $request, $id)
{
    $request->validate([
        'salary_per_day' => 'required|integer|min:0'
    ]);

    $user = User::findOrFail($id);
    $user->salary_per_day = $request->salary_per_day;
    $user->save();

    return back()->with('success', 'Gaji per hari berhasil diperbarui.');
}

public function sales()
{
    return view('sales.dashboard'); // Pastikan file view-nya udah dibuat
}

public function notifikasi()
{
    $user = Auth::user();

    $logs = Activity::where('causer_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->take(20)
                    ->get();

    return view('sales.notifikasi', compact('logs'));
}



}
