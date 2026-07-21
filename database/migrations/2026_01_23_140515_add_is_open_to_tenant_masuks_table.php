<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tenant_masuks', function (Blueprint $table) {
            // Menambahkan kolom boolean, default false (Tutup) atau true (Buka)
            $table->boolean('is_open')->default(false)->after('no_whatsapp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_masuks', function (Blueprint $table) {
            //
        });
    }
};
