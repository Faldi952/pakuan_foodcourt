<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayarans', 'nama_tenant')) {
                $table->string('nama_tenant')->nullable()->after('kode_pembayaran');
            }
            if (!Schema::hasColumn('pembayarans', 'kode_tenant')) {
                $table->string('kode_tenant')->nullable()->after('nama_tenant');
            }
            if (!Schema::hasColumn('pembayarans', 'kode_pembayaran')) {
                $table->string('kode_pembayaran')->nullable()->after('id');
            }
        });
    }

    public function down()
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn(['nama_tenant', 'kode_tenant', 'kode_pembayaran']);
        });
    }
};
