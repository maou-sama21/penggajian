<?php

namespace App\Http\Controllers;

use App\Models\TargetSale;
use App\Models\User;
use Illuminate\Http\Request;

class TargetSaleController extends Controller
{
    public function index(Request $request)
    {
        $filterBulan = $request->bulan;
        $filterTahun = $request->tahun;

        // Query utama
        $targetsQuery = TargetSale::with('user');

        // Filter bulan
        if ($filterBulan) {
            $targetsQuery->where('bulan', $filterBulan);
        }

        // Filter tahun berdasarkan created_at
        if ($filterTahun) {
            $targetsQuery->whereYear('created_at', $filterTahun);
        }

        // Ambil data target
        $targets = $targetsQuery->get()->map(function ($target) {
            $bulanMap = [
                'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
                'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
                'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
            ];

            $bulanLower = strtolower($target->bulan);
            $bulan = $bulanMap[$bulanLower] ?? 1;

            // Hitung pencapaian sales
            $totalSales = \App\Models\SalesReport::where('sales_id', $target->user_id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', now()->year)
                ->sum('pencapaian');

            return (object)[
                'id' => $target->id,
                'user' => $target->user,
                'bulan' => $target->bulan,
                'tahun' => $target->created_at->format('Y'),
                'target' => $target->target,
                'sales_amount' => $totalSales,
                'percentage' => $target->target > 0 ? round(($totalSales / $target->target) * 100) : 0,
            ];
        });

        // List bulan
        $bulanList = [
            'januari','februari','maret','april','mei','juni',
            'juli','agustus','september','oktober','november','desember'
        ];

        // List tahun otomatis dari 2022 - sekarang
        $tahunList = range(2022, date('Y'));

        return view('auth.target.index', compact(
            'targets', 'bulanList', 'tahunList', 'filterBulan', 'filterTahun'
        ));
    }

    public function create()
    {
        $staffList = User::where('role', 'sales')->get();
        return view('auth.target.create', compact('staffList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bulan' => 'required|string',
            'target' => 'required|numeric',
        ]);

        TargetSale::create($request->all());

        return redirect()->route('target-sales.index')->with('success', 'Target berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $target = TargetSale::findOrFail($id);
        $staffList = User::where('role', 'sales')->get();
        return view('auth.target.edit', compact('target', 'staffList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bulan' => 'required|string',
            'target' => 'required|numeric',
        ]);

        $target = TargetSale::findOrFail($id);
        $target->update($request->all());

        return redirect()->route('target-sales.index')->with('success', 'Target berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $target = TargetSale::findOrFail($id);
        $target->delete();

        return redirect()->route('target-sales.index')->with('success', 'Target berhasil dihapus.');
    }
}
