<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->boolean('is_landing')->default(false)->after('id');
            $table->string('nama_menu')->nullable()->after('deskripsi_usaha');
            $table->string('foto_menu_path')->nullable()->after('nama_menu');
            $table->decimal('modal_usaha', 15, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn(['is_landing', 'nama_menu', 'foto_menu_path']);
            $table->decimal('modal_usaha', 15, 2)->nullable(false)->change();
        });
    }
};
