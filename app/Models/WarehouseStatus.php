<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseStatus extends Model
{
    protected $fillable = [
        'warehouse_code',
        'warehouse_name',
        'max_capacity_slots',
        'used_slots',
        'total_pallets',
        'used_pallets',
        'damaged_pallets',
    ];

    public function getAvailablePalletsAttribute(): int
    {
        return max(0, $this->total_pallets - $this->used_pallets - $this->damaged_pallets);
    }

    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->max_capacity_slots - $this->used_slots);
    }

    public function getOccupancyPercentageAttribute(): float
    {
        if ($this->max_capacity_slots <= 0) {
            return 0;
        }
        return round(($this->used_slots / $this->max_capacity_slots) * 100, 1);
    }
}
