<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_mejas', function (Blueprint $table) {
            $table->id();
            $table->string('no_meja')->unique();
            $table->enum('status', ['kosong', 'memilih_menu', 'menunggu_pesanan'])->default('kosong');
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_mejas');
    }
};
