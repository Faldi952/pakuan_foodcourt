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
        Schema::create('jadwal_events', function (Blueprint $table) {
            $table->id();
            $table->string('asal_event')->nullable(); // Kampus Universitas Pakuan / Eksternal
            $table->string('nama_event');
            $table->date('tanggal_event');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('pic');
            $table->string('no_whatsapp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_events');
    }
};
