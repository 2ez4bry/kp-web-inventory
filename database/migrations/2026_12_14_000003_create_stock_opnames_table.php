<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel stock_opnames (per sesi pengecekan) dan menghubungkan ke stock_adjustments
    public function up(): void
    {
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->text('notes')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('matched_count')->default(0);
            $table->integer('adjusted_count')->default(0);
            $table->timestamps();
        });

        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->foreignId('stock_opname_id')
                ->nullable()
                ->after('id')
                ->constrained('stock_opnames')
                ->cascadeOnDelete();
        });
    }

    // Mengembalikan perubahan tabel jika rollback
    public function down(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->dropForeign(['stock_opname_id']);
            $table->dropColumn('stock_opname_id');
        });

        Schema::dropIfExists('stock_opnames');
    }
};
