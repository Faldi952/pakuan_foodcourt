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
        Schema::create('menu_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->decimal('harga_menu', 15, 2);
            $table->string('jenis_menu')->nullable();
            $table->string('kategori_menu')->nullable();
            $table->string('foto_menu_path')->nullable();
            $table->string('asal_tenant_nama')->nullable(); // Nama tenant asli (opsional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_rekomendasis');
    }
};
