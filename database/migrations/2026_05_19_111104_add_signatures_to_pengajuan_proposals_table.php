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
        Schema::table('pengajuan_proposals', function (Blueprint $table) {
            $table->longText('signature_draft')->nullable();
            $table->longText('signature_adjs')->nullable();
            $table->longText('signature_dcs')->nullable();
            $table->longText('reviewed_signatures')->nullable(); // JSON array for multiple signatures
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_proposals', function (Blueprint $table) {
            $table->dropColumn(['signature_draft', 'signature_adjs', 'signature_dcs', 'reviewed_signatures']);
        });
    }
};
