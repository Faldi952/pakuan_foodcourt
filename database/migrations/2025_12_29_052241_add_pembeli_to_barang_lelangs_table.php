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
            // Menambahkan kolom status (tersedia/lelang/dikembalikan)
            if (!Schema::hasColumn('barang_lelangs', 'status')) {
                $table->string('status')->nullable()->default('tersedia')->after('kelayakan');
            }

            // Menambahkan kolom harga_lelang (nominal terjual)
            if (!Schema::hasColumn('barang_lelangs', 'harga_lelang')) {
                $table->bigInteger('harga_lelang')->nullable()->after('status');
            }

            // Menambahkan kolom pembeli (nama pembeli atau penerima pengembalian)
            if (!Schema::hasColumn('barang_lelangs', 'pembeli')) {
                $table->string('pembeli')->nullable()->after('harga_lelang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang_lelangs', function (Blueprint $table) {
            $table->dropColumn(['status', 'harga_lelang', 'pembeli']);
        });
    }
};
