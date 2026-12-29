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
        Schema::create('transaksi_penarikan', function (Blueprint $table) {
            $table->string('id')->primary(); // ID unik untuk penarikan
            $table->date('tanggal'); // Tanggal penarikan
            $table->string('id_nasabah');
            $table->foreign('id_nasabah')->references('id')->on('nasabah')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2); // Jumlah penarikan
            $table->decimal('saldo_tersisa', 15, 2)->default(0); // Saldo nasabah setelah penarikan
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_penarikan');
    }
};
