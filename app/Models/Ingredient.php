<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'category',
        'unit',
        'stock',
        'minimum_stock',
    ];

    // Relasi banyak-ke-banyak ke supplier
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class);
    }

    // Relasi satu-ke-banyak ke riwayat barang masuk
    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    // Relasi satu-ke-banyak ke riwayat barang keluar
    public function stockOuts()
    {
        return $this->hasMany(StockOut::class);
    }

    // Relasi satu-ke-banyak ke riwayat stok opname
    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    // Menentukan status stok berdasarkan stok saat ini dan stok minimum
    public function stockStatus()
    {
        if ((float) $this->stock <= 0) {
            return 'habis';
        }

        if ((float) $this->stock <= (float) $this->minimum_stock) {
            return 'menipis';
        }

        return 'tersedia';
    }
}
