<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel stock_adjustments (riwayat stok opname / penyesuaian stok)
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->decimal('system_stock', 10, 2);
            $table->decimal('actual_stock', 10, 2);
            $table->decimal('difference', 10, 2);
            $table->date('date');
            $table->string('reason');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    // Menghapus tabel stock_adjustments jika rollback
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
