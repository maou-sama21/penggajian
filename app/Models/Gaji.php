<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $table = 'gaji';

    protected $fillable = [
        'user_id',
        'bulan',
        'gaji_pokok',
        'bonus',
        'potongan',
        'total_gaji',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
