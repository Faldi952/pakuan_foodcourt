<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('barang_lelangs', function (Blueprint $table) {
            // Tambahkan kolom status dan harga_lelang
            $table->string('status')->nullable()->default('tersedia')->after('kelayakan');
            $table->bigInteger('harga_lelang')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('barang_lelangs', function (Blueprint $table) {
            $table->dropColumn(['status', 'harga_lelang']);
        });
    }
};
