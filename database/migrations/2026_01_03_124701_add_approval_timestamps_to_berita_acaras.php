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
        Schema::table('berita_acaras', function (Blueprint $table) {
            $table->timestamp('mo_approved_at')->nullable();
            $table->timestamp('gm_approved_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('berita_acaras', function (Blueprint $table) {
            $table->dropColumn(['mo_approved_at', 'gm_approved_at']);
        });
    }
};
