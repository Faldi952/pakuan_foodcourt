<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('deposit_keluars', function (Blueprint $table) {
            $table->string('jenis_keluar')->nullable()->after('tanggal_keluar'); // dikembalikan / pembayaran_sewa
        });
    }

    public function down()
    {
        Schema::table('deposit_keluars', function (Blueprint $table) {
            $table->dropColumn('jenis_keluar');
        });
    }
};
