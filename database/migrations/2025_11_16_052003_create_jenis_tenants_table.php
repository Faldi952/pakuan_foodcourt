<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenis_tenants', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_tenant');
            $table->integer('jumlah_tenant')->default(0);
            $table->bigInteger('harga_sewa')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jenis_tenants');
    }
};
