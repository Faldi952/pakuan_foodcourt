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
        Schema::table('pengajuan_proposal_items', function (Blueprint $table) {
            $table->longText('foto_rusak')->nullable()->after('keterangan');
            $table->longText('foto_beli')->nullable()->after('foto_rusak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_proposal_items', function (Blueprint $table) {
            $table->dropColumn(['foto_rusak', 'foto_beli']);
        });
    }
};
