<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenant_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemilik');
            $table->string('no_whatsapp');
            $table->string('ktp_path')->nullable();
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->date('tanggal_sewa');
            $table->string('foto_tenant_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenant_masuks');
    }
};
