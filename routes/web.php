<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TargetSaleController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\HrController;
// ---------------- Redirect Utama ----------------
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(auth()->user()->role . '.dashboard')
        : redirect()->route('login.form');
});

// ---------------- Login & Logout ----------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------------- Admin ----------------
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::post('/transaksi/bayar', [TransaksiController::class, 'bayar'])->name('transaksi.bayar');
});

// ---------------- HR ----------------
Route::middleware(['auth', 'role:hr'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'hr'])->name('hr.dashboard');
    
    // Gaji
    Route::resource('/gaji', GajiController::class);
    Route::post('/gaji/{id}/approve', [GajiController::class, 'approve'])->name('gaji.approve');

    // Karyawan
    Route::resource('/karyawan', KaryawanController::class);

    // Target Sales
    Route::resource('/target-sales', TargetSaleController::class);

    // Export Excel
    Route::get('/hr/export/excel', [DashboardController::class, 'exportExcel'])->name('hr.export.excel');

    // Laporan Sales
    Route::get('/hr/laporan-sales', [HrController::class, 'laporanSales'])->name('hr.laporan.sales');
    Route::put('/hr/update-salary/{id}', [HrController::class, 'updateSalary'])->name('hr.updateSalary');

    
    // NOtifikasi
    Route::post('/notifikasi/kirim', [HrController::class, 'kirimNotifikasi'])->name('hr.kirimNotifikasi');
    Route::get('/notifikasi', [HrController::class, 'halamanNotifikasi'])->name('hr.notifikasi');

});

// ---------------- Staff ----------------
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])->name('staff.dashboard');

    // Presensi
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index.staff');
    Route::post('/presensi', [PresensiController::class, 'store'])->name('presensi.store.sales');
    
});

// ---------------- Sales ----------------
Route::middleware(['auth', 'role:sales'])->group(function () {
    Route::get('/sales/dashboard', [SalesController::class, 'dashboard'])->name('sales.dashboard');
    Route::get('/sales/laporan', [SalesController::class, 'laporan'])->name('sales.laporan');
    Route::get('/sales/input-laporan', [SalesController::class, 'formLaporan'])->name('sales.form');
    Route::post('/sales/submit', [SalesController::class, 'submit'])->name('sales.submit');

    // Target Penjualan (hanya lihat)
   Route::get('/sales/target', [SalesController::class, 'targetSales'])->name('sales.target');

    // notif
    Route::get('/sales/notifikasi', [SalesController::class, 'halamanNotifikasiSales'])->name('sales.notifikasi');


    // Presensi
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index.sales');
    Route::post('/presensi', [PresensiController::class, 'store'])->name('presensi.store.sales');

    // Akun/Profile
    // Akun/Profile untuk Sales
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

});

// ---------------- Umum ----------------
Route::middleware(['auth'])->group(function () {
    Route::get('/presensi/foto', [PresensiController::class, 'showForm'])->name('presensi.foto');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
});
