<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'user_id', 'tanggal', 'qr_data', 'photo_path',
        'latitude', 'longitude', 'waktu_presensi', 'valid'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Jika tidak ada kolom presensi_id di sales_reports, hapus relasi ini:
    // public function salesReport()
    // {
    //     return $this->hasOne(SalesReport::class, 'presensi_id');
    // }
}
