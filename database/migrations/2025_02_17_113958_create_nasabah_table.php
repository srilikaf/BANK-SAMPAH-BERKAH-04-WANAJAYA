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
        Schema::create('nasabah', function (Blueprint $table) {
            $table->string('id')->primary(); // ID Nasabah (Primary Key)
            $table->string('nama_depan')->nullable(); // Nama Depan Nasabah
            $table->string('nama_belakang')->nullable(); // Nama Belakang Nasabah
            $table->string('alamat')->nullable(); // Alamat Nasabah
            $table->string('telpon')->nullable(); // No Telpon Nasabah
            $table->decimal('saldo', 20, 2)->default(0); // Saldo Nasabah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nasabah');
    }
};
