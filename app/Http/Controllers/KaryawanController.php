<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    // Tampilkan semua karyawan
    public function index()
    {
        $karyawans = User::whereIn('role', ['staff', 'admin', 'sales'])->get();
        return view('auth.karyawan.index', compact('karyawans'));
    }

    // Tampilkan form tambah karyawan
    public function create()
    {
        return view('auth.karyawan.create');
    }

    // Simpan data karyawan baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'bank_name' => 'required',
            'bank_number' => 'required',
            'password' => 'required|min:6',
            'role' => 'required|in:staff,sales,admin',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'bank_name' => $request->bank_name,
            'bank_number' => $request->bank_number,
            'password' => Hash::make($request->password),
            'role' => $request->role, // ✅ Ambil dari input form
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        return view('auth.karyawan.edit', compact('karyawan'));
    }

    // Update data karyawan
    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $karyawan->id,
            'bank_name' => 'required',
            'bank_number' => 'required',
            'role' => 'required|in:staff,sales,admin',
        ]);

        $karyawan->update([
            'name' => $request->name,
            'username' => $request->username,
            'bank_name' => $request->bank_name,
            'bank_number' => $request->bank_number,
            'role' => $request->role, // ✅ Simpan perubahan role
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diupdate.');
    }

    // Hapus karyawan
    public function destroy($id)
    {
        $karyawan = User::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
