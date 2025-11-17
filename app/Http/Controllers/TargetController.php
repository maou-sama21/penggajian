<?php
namespace App\Http\Controllers;

use App\Models\TargetSale;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index()
    {
        $targets = TargetSale::all();
        return view('auth.target.index', compact('targets'));
    }

    public function create()
    {
        return view('auth.target.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'bulan' => 'required',
            'target' => 'required|integer',
        ]);

        TargetSale::create($request->all());

        return redirect()->route('target.index')->with('success', 'Target berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $target = TargetSale::findOrFail($id);
        return view('auth.target.edit', compact('target'));
    }

    public function update(Request $request, $id)
    {
        $target = TargetSale::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'bulan' => 'required',
            'target' => 'required|integer',
        ]);

        $target->update($request->all());

        return redirect()->route('target.index')->with('success', 'Target berhasil diupdate.');
    }

    public function destroy($id)
    {
        $target = TargetSale::findOrFail($id);
        $target->delete();

        return redirect()->route('target.index')->with('success', 'Target berhasil dihapus.');
    }
}