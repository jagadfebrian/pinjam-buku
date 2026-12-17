<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_admin')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_eksemplar')->constrained('eksemplar')->restrictOnDelete();
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();
            $table->unsignedTinyInteger('jumlah_perpanjangan')->default(0);
            $table->decimal('denda', 10, 2)->default(0);
            $table->enum('status_denda', ['tidak_ada', 'belum_lunas', 'lunas'])->default('tidak_ada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
