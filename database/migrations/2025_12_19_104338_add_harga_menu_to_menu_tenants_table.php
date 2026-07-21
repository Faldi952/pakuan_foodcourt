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
        Schema::table('menu_tenants', function (Blueprint $table) {
            $table->integer('harga_menu')->default(0)->after('nama_menu');
        });
    }

    public function down()
    {
        Schema::table('menu_tenants', function (Blueprint $table) {
            $table->dropColumn('harga_menu');
        });
    }
};
