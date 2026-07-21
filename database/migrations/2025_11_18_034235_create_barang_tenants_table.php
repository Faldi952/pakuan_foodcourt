<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('barang_tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_masuk_id')->constrained('tenant_masuks')->onDelete('cascade');
            $table->string('nama_barang');
            $table->integer('jumlah_barang');
            $table->integer('listrik');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang_tenants');
    }
};
