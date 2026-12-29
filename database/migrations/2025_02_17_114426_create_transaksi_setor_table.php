<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_setor', function (Blueprint $table) {
            $table->string('id')->primary(); // id setor
            $table->date('tanggal'); // tanggal setor
            $table->string('nama_sampah'); // nama sampah
            $table->decimal('berat', 8, 2); // berat setor
            $table->decimal('harga_per_kg', 10, 2); // harga sampah per kg
            $table->decimal('total_harga', 10, 2)->default(0); // total harga 
            $table->string('id_nasabah'); // Kolom id_nasabah bertipe string
            $table->foreign('id_nasabah')->references('id')->on('nasabah')->onDelete('cascade'); // Relasi ke tabel nasabah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_setor');
    }
};
