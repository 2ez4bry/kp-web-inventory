<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'ingredient_id',
        'quantity',
        'date',
        'purpose',
        'notes',
    ];

    // Relasi ke bahan baku yang keluar
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
