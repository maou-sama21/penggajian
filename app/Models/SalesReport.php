<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    protected $table = 'sales_reports';

    protected $fillable = [
        'sales_id', 'nama_toko', 'keterangan', 'pencapaian', 'tanggal'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'sales_id');
    }

    public function sales()
    {
        return $this->belongsTo(User::class, 'sales_id');
    }

    // Hapus relasi ini jika tidak ada kolom presensi_id
    // public function presensi()
    // {
    //     return $this->belongsTo(Presensi::class);
    // }
}
