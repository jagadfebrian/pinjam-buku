<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eksemplar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_buku')->constrained('bukus')->restrictOnDelete();
            $table->string('kode_eksemplar', 30)->unique();
            $table->string('lokasi_rak', 50)->nullable();
            $table->enum('kondisi', ['baik', 'rusak', 'hilang'])->default('baik');
            $table->enum('status', ['tersedia', 'dipinjam', 'tidak_tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eksemplar');
    }
};
