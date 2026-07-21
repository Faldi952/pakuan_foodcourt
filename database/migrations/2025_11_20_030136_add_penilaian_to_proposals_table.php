<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->enum('status_spv', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_mo', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_gm', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('catatan_spv')->nullable();
            $table->text('catatan_mo')->nullable();
            $table->text('catatan_gm')->nullable();
            $table->boolean('final_status')->default(false); // true jika semua sudah approve
        });
    }

    public function down()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn([
                'status_spv',
                'status_mo',
                'status_gm',
                'catatan_spv',
                'catatan_mo',
                'catatan_gm',
                'final_status'
            ]);
        });
    }
};
