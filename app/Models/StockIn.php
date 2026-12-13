<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'ingredient_id',
        'supplier_id',
        'quantity',
        'date',
        'notes',
    ];

    // Relasi ke bahan baku yang masuk
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    // Relasi ke supplier pengirim
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
