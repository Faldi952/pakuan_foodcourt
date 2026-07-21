<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deposit_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_deposit')->unique();
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->decimal('jumlah_deposit', 15, 2);
            $table->date('tanggal_masuk');
            $table->text('keterangan')->nullable();
            $table->string('bukti_transaksi_path')->nullable();
            $table->timestamps();
        });

        Schema::create('deposit_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('kode_deposit_keluar')->unique();
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->decimal('jumlah_keluar', 15, 2);
            $table->date('tanggal_keluar');
            $table->text('keterangan')->nullable();
            $table->string('bukti_transaksi_path')->nullable();
            $table->timestamps();
        });

        Schema::create('monitoring_deposits', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tenant');
            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->decimal('total_masuk', 15, 2)->default(0);
            $table->decimal('total_keluar', 15, 2)->default(0);
            $table->decimal('saldo_akhir', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('monitoring_deposits');
        Schema::dropIfExists('deposit_keluars');
        Schema::dropIfExists('deposit_masuks');
    }
};
