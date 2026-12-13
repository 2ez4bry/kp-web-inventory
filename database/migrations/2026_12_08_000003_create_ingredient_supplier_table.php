<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel penghubung antara bahan baku dan supplier
    public function up(): void
    {
        Schema::create('ingredient_supplier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
        });
    }

    // Menghapus tabel penghubung jika rollback
    public function down(): void
    {
        Schema::dropIfExists('ingredient_supplier');
    }
};
