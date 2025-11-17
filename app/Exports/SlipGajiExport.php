<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SlipGajiExport implements FromView
{
    protected $bulan, $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        $users = User::with(['presensi' => function ($query) {
            $query->whereMonth('tanggal', $this->bulan)
                  ->whereYear('tanggal', $this->tahun);
        }])->get();

        return view('exports.slip-gaji', [
            'users' => $users,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ]);
    }
}
