<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('periode')->nullable(); // bulanan, mingguan, harian
            $table->string('tenant_masuk_id')->nullable(); // Relasi ke tenant masuk
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('periode');
            $table->dropColumn('tenant_masuk_id');
        });
    }
};
