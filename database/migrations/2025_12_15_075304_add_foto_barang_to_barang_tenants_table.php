<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('barang_tenants', function (Blueprint $table) {
            // Tambah kolom foto_barang (nullable karena foto opsional)
            $table->string('foto_barang')->nullable()->after('listrik');
        });
    }

    public function down()
    {
        Schema::table('barang_tenants', function (Blueprint $table) {
            $table->dropColumn('foto_barang');
        });
    }
};
