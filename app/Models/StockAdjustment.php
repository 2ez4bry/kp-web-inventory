<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'stock_opname_id',
        'ingredient_id',
        'system_stock',
        'actual_stock',
        'difference',
        'date',
        'reason',
        'notes',
    ];

    // Relasi ke sesi stok opname
    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    // Relasi ke bahan baku yang disesuaikan
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
