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
        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('tenant_masuk_id')->nullable()->constrained('tenant_masuks')->onDelete('set null');
            $table->boolean('tampilkan_piutang')->default(false);
            $table->string('ttd_digital_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->dropForeign(['tenant_masuk_id']);
            $table->dropColumn(['tenant_masuk_id', 'tampilkan_piutang', 'ttd_digital_path']);
        });
    }
};
