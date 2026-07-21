<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenis_berita_acaras', function (Blueprint $table) {
            $table->id();
            $table->string('kode_berita_acara');
            $table->string('jenis_berita_acara');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jenis_berita_acaras');
    }
};
