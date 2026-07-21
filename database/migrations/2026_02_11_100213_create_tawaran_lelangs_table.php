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
        Schema::create('tawaran_lelangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_lelang_id')->constrained('barang_lelangs')->onDelete('cascade');
            $table->string('nama_penawar');
            $table->string('whatsapp');
            $table->decimal('nominal_tawaran', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tawaran_lelangs');
    }
};
