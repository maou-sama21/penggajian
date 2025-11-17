<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesReport;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;


class SalesController extends Controller
{
    // Tampilkan form input laporan
    public function formLaporan()
    {
        return view('sales.input-laporan');
    }

    // Proses submit laporan
    public function submit(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString();

        // Cek apakah user sudah presensi hari ini
        $presensi = Presensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->where('valid', true)
            ->first();

        if (!$presensi) {
            return back()->withErrors(['presensi' => 'Anda belum melakukan presensi hari ini.']);
        }

        // Validasi input
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'pencapaian' => 'required|integer|min:1000',
            'tanggal' => 'required|date',
        ]);

        // Simpan laporan
        SalesReport::create([
            'sales_id' => $user->id,
            'nama_toko' => $request->nama_toko,
            'keterangan' => $request->keterangan,
            'pencapaian' => $request->pencapaian,
            'tanggal' => $request->tanggal,
        ]);

        return back()->with('success', 'Laporan berhasil ditambahkan!');
    }

    // Tampilkan daftar laporan
    public function laporan()
    {
        $laporan = DB::table('sales_reports')
            ->where('sales_id', auth()->id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('sales.laporan', compact('laporan'));
    }

    // Tampilkan dashboard pencapaian vs target bulan ini
    public function dashboard()
    {
        $user = Auth::user();
        $bulanSekarang = now()->locale('id')->translatedFormat('F');
        $bulanLower = strtolower($bulanSekarang);

        $targetBulanIni = DB::table('target_sales')
            ->where('user_id', $user->id)
            ->whereRaw('LOWER(bulan) = ?', [$bulanLower])
            ->value('target') ?? 0;

        $tercapaiBulanIni = DB::table('sales_reports')
            ->where('sales_id', $user->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('pencapaian');

        return view('sales.dashboard', compact('targetBulanIni', 'tercapaiBulanIni'));
    }

    // ✅ Tampilkan halaman Target Penjualan
    public function targetSales()
    {
        $user = Auth::user();

        // Mapping bulan Indonesia ke angka bulan
        $bulanMap = [
            'januari' => 1,
            'februari' => 2,
            'maret' => 3,
            'april' => 4,
            'mei' => 5,
            'juni' => 6,
            'juli' => 7,
            'agustus' => 8,
            'september' => 9,
            'oktober' => 10,
            'november' => 11,
            'desember' => 12,
        ];

        // Ambil semua target user ini
        $targets = DB::table('target_sales')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($target) use ($user, $bulanMap) {
                // Ubah nama bulan ke angka
                $bulanLower = strtolower($target->bulan);
                $bulanAngka = $bulanMap[$bulanLower] ?? null;

                if (!$bulanAngka) {
                    $target->capaian = 0;
                    $target->persentase = 0;
                    return $target;
                }

                // Hitung capaian dari laporan
                $capaian = DB::table('sales_reports')
                    ->where('sales_id', $user->id)
                    ->whereMonth('tanggal', $bulanAngka)
                    ->whereYear('tanggal', now()->year)
                    ->sum('pencapaian');

                $target->capaian = $capaian;
                $target->persentase = $target->target > 0 ? round(($capaian / $target->target) * 100, 2) : 0;

                return $target;
            });

        return view('auth.target.sales', compact('targets'));
    }

    public function halamanNotifikasiSales()
    {
        $user = auth()->user();

        // Ambil aktivitas yang ditujukan ke user ini
        $notifikasi = Activity::where('subject_type', 'App\Models\User')
            ->where('subject_id', $user->id)
            ->where('log_name', 'default') // default log name, bisa diubah kalau kamu pakai log channel
            ->latest()
            ->get();

        return view('sales.notifikasi', compact('notifikasi'));
    }


}
