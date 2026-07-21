<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('menu_tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_masuk_id')->constrained('tenant_masuks')->onDelete('cascade');
            $table->string('nama_menu');
            $table->string('jenis_menu');
            $table->string('kategori_menu');
            $table->string('foto_menu_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menu_tenants');
    }
};
