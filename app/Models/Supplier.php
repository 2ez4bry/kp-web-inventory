<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'address',
    ];

    // Relasi banyak-ke-banyak ke bahan baku
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class);
    }

    // Relasi satu-ke-banyak ke riwayat barang masuk
    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }
}
