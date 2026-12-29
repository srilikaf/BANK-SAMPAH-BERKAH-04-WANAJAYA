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
        Schema::create('sampah', function (Blueprint $table) {
            $table->string('id')->primary(); // ID sampah (Primary Key)
            $table->enum('jenis_sampah', ['Plastik', 'Kaca', 'Kertas', 'Logam', 'Lainnya'])->nullable(false); // Jenis sampah
            $table->string('nama_sampah', 100)->nullable(false); // Nama spesifik sampah
            $table->decimal('harga_per_kg', 10, 2)->nullable(false); // Harga per kg
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sampah');
    }
};
