<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku_code',
        'name',
        'cartons_per_pallet',
        'is_active',
    ];

    public function dailyLogs()
    {
        return $this->hasMany(DailyLog::class);
    }
}
