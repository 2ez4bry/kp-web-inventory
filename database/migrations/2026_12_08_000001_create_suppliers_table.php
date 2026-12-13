<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel suppliers
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('phone');
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    // Menghapus tabel suppliers jika rollback
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
