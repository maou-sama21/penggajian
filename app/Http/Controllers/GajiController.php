<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;

class GajiController extends Controller
{
    public function index()
    {
        $data = Gaji::all();
        return view('gaji.index', compact('data'));
    }

    public function create()
    {
        return view('gaji.create');
    }

    public function store(Request $request)
    {
        Gaji::create($request->all());
        return redirect()->route('gaji.index')->with('success', 'Gaji berhasil ditambahkan');
    }

    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);
        return view('gaji.edit', compact('gaji'));
    }

    public function update(Request $request, $id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->update($request->all());
        return redirect()->route('gaji.index')->with('success', 'Gaji berhasil diupdate');
    }

    public function destroy($id)
    {
        Gaji::findOrFail($id)->delete();
        return back()->with('success', 'Gaji berhasil dihapus');
    }

    public function approve($id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->status = 'approved';
        $gaji->save();

        return back()->with('success', 'Gaji disetujui');
    }
}
