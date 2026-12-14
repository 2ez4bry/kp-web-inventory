<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'date',
        'notes',
        'total_items',
        'matched_count',
        'adjusted_count',
    ];

    // Relasi satu-ke-banyak ke detail bahan yang dicek pada sesi opname ini
    public function items()
    {
        return $this->hasMany(StockAdjustment::class);
    }
}
