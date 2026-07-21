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
        Schema::create('saran_kritiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable()->default('Anonim');
            $table->string('email')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('kategori')->nullable(); // Tetap simpan meski tidak ditampilkan di tabel utama
            $table->text('pesan'); // Ini isi Saran & Kritik
            $table->integer('rating')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saran_kritiks');
    }
};
