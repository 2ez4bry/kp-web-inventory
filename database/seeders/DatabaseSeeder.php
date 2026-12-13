<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // Mengisi data awal: 1 akun pemilik, supplier contoh, dan bahan baku contoh
    public function run(): void
    {
        // 1. Membuat satu akun pemilik cafe dari .env
        User::updateOrCreate(
            ['email' => env('OWNER_EMAIL', 'admin@gmail.com')],
            [
                'name' => env('OWNER_NAME', 'Bryan Gandarasa'),
                'password' => Hash::make(env('OWNER_PASSWORD', 'admin123')),
            ]
        );

        // 2. Membuat data supplier contoh (dari UI lama)
        $kopiSupplier = Supplier::create([
            'name' => 'Perusahaan kopi ABC',
            'contact_person' => 'Budi',
            'phone' => '081234567890',
            'address' => 'Jl. Kopi No. 1',
        ]);

        $susuSupplier = Supplier::create([
            'name' => 'Perusahaan susu ABC',
            'contact_person' => 'Siti',
            'phone' => '081234567891',
            'address' => 'Jl. Susu No. 2',
        ]);

        $sirupSupplier = Supplier::create([
            'name' => 'Perusahaan sirup ABC',
            'contact_person' => 'Andi',
            'phone' => '081234567892',
            'address' => 'Jl. Sirup No. 3',
        ]);

        $tehSupplier = Supplier::create([
            'name' => 'Perusahaan teh ABC',
            'contact_person' => 'Dewi',
            'phone' => '081234567893',
            'address' => 'Jl. Teh No. 4',
        ]);

        // 3. Membuat data bahan baku contoh (dari UI lama)
        $daftarBahan = [
            [
                'name' => 'Susu full cream',
                'category' => 'Dairy',
                'unit' => 'kotak',
                'stock' => 4,
                'minimum_stock' => 5,
                'supplier_ids' => [$susuSupplier->id],
            ],
            [
                'name' => 'Sirup leci',
                'category' => 'Sirup',
                'unit' => 'botol',
                'stock' => 2,
                'minimum_stock' => 2,
                'supplier_ids' => [$sirupSupplier->id],
            ],
            [
                'name' => 'Bubuk cokelat',
                'category' => 'Bubuk',
                'unit' => 'kg',
                'stock' => 0,
                'minimum_stock' => 2,
                'supplier_ids' => [$sirupSupplier->id],
            ],
            [
                'name' => 'Biji kopi arabika',
                'category' => 'Kopi',
                'unit' => 'kg',
                'stock' => 12,
                'minimum_stock' => 3,
                'supplier_ids' => [$kopiSupplier->id],
            ],
            [
                'name' => 'Gula pasir',
                'category' => 'Pemanis',
                'unit' => 'kg',
                'stock' => 15,
                'minimum_stock' => 3,
                'supplier_ids' => [$susuSupplier->id],
            ],
            [
                'name' => 'Bubuk matcha',
                'category' => 'Bubuk',
                'unit' => 'kg',
                'stock' => 8,
                'minimum_stock' => 2,
                'supplier_ids' => [$tehSupplier->id],
            ],
            [
                'name' => 'Biji kopi robusta',
                'category' => 'Kopi',
                'unit' => 'kg',
                'stock' => 8,
                'minimum_stock' => 3,
                'supplier_ids' => [$kopiSupplier->id],
            ],
            [
                'name' => 'Susu oat',
                'category' => 'Dairy',
                'unit' => 'kotak',
                'stock' => 6,
                'minimum_stock' => 3,
                'supplier_ids' => [$susuSupplier->id],
            ],
        ];

        // Simpan tiap bahan lalu hubungkan ke supplier-nya
        foreach ($daftarBahan as $item) {
            $supplierIds = $item['supplier_ids'];
            unset($item['supplier_ids']);

            $ingredient = Ingredient::create($item);
            $ingredient->suppliers()->attach($supplierIds);
        }
    }
}
