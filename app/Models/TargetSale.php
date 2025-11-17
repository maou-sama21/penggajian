<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetSale extends Model
{
    protected $table = 'target_sales';

    protected $fillable = ['user_id', 'bulan', 'target'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function reports()
{
    return $this->hasMany(\App\Models\SalesReport::class, 'sales_id', 'user_id');
}

}
