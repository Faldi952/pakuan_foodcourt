<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('barang_lelangs', function (Blueprint $table) {
            $table->id();
            // Mengaitkan ke table tenant_masuk yang sudah ada di sistem Anda
            $table->foreignId('tenant_id')->constrained('tenant_masuks')->onDelete('cascade');
            $table->string('nama_barang');
            $table->string('foto')->nullable();
            $table->decimal('harga_baru', 15, 2);
            $table->decimal('harga_second', 15, 2);
            $table->integer('kelayakan'); // Persentase 0-100
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_lelangs');
    }
};
