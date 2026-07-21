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
        Schema::table('deposit_keluars', function (Blueprint $table) {
            $table->string('ttd_tenant_path')->nullable();
            $table->string('ttd_admin_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deposit_keluars', function (Blueprint $table) {
            $table->dropColumn(['ttd_tenant_path', 'ttd_admin_path']);
        });
    }
};
