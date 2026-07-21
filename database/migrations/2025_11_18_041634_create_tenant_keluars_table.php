<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenant_keluars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_masuk_id')->constrained('tenant_masuks')->onDelete('cascade');
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->date('tanggal_keluar');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenant_keluars');
    }
};
