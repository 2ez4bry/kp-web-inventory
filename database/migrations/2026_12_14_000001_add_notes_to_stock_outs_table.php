<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom notes (opsional) ke tabel stock_outs
    public function up(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('purpose');
        });
    }

    // Menghapus kolom notes jika rollback
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
