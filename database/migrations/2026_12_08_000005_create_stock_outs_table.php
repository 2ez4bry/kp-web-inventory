<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel stock_outs (pencatatan barang keluar)
    public function up(): void
    {
        Schema::create('stock_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->date('date');
            $table->string('purpose');
            $table->timestamps();
        });
    }

    // Menghapus tabel stock_outs jika rollback
    public function down(): void
    {
        Schema::dropIfExists('stock_outs');
    }
};
