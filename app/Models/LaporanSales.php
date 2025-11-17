<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanSales extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'target', 'tercapai'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
