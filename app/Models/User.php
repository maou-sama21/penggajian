<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Presensi;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
protected $fillable = [
    'name',
    'username',
    'password',
    'role',
    'bank_name',
    'bank_number',
    
];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function targetSales()
{
    return $this->hasMany(TargetSale::class, 'nama', 'name');
}

public function salesReports()
{
    return $this->hasMany(SalesReport::class, 'nama_sales', 'name');
}

public function presensi()
{
    return $this->hasMany(Presensi::class);
}

public function getGajiTotalAttribute()
    {
        return $this->salary_per_day * $this->presensi()->count();
    }

public function reports()
{
    return $this->hasMany(SalesReport::class, 'sales_id');
}
}
