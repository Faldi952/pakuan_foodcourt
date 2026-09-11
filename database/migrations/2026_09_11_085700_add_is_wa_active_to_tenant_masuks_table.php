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
        Schema::table('tenant_masuks', function (Blueprint $table) {
            $table->boolean('is_wa_active')->default(true)->after('is_open');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_masuks', function (Blueprint $table) {
            $table->dropColumn('is_wa_active');
        });
    }
};
