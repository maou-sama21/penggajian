<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Penggajian;

class PenggajianController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    // ⬇️ Cetak slip PDF masuk di bawah sini
    public function cetakSlip($id)
    {
        $penggajian = Penggajian::with('karyawan')->findOrFail($id);
        $pdf = Pdf::loadView('slip-gaji', compact('penggajian'));
        return $pdf->download('slip-gaji-' . $penggajian->karyawan->nama . '.pdf');
    }
}
