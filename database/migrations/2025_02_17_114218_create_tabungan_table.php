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
        Schema::create('tabungan', function (Blueprint $table) {
            $table->string('id')->primary(); // ID Tabungan
            $table->string('id_nasabah');
            $table->foreign('id_nasabah')->references('id')->on('nasabah')->onDelete('cascade');
            $table->string('nama', 100)->nullable(); // Nama
            $table->decimal('saldo', 15, 2)->default(0); // Saldo Awal
            $table->json('riwayat')->nullable(); // Riwayat transaksi dalam bentuk JSON
            $table->timestamps(); // Created_at dan Updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabungan');
    }
};
