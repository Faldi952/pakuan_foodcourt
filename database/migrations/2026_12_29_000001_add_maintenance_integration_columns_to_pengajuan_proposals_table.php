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
            if (!Schema::hasColumn('pengajuan_proposals', 'source_system')) {
                $table->string('source_system', 50)->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('pengajuan_proposals', 'external_ref')) {
                $table->string('external_ref', 100)->nullable()->unique()->after('source_system');
            }
            if (!Schema::hasColumn('pengajuan_proposals', 'external_inspection_id')) {
                $table->unsignedBigInteger('external_inspection_id')->nullable()->after('external_ref');
            }
            if (!Schema::hasColumn('pengajuan_proposals', 'external_proposal_id')) {
                $table->unsignedBigInteger('external_proposal_id')->nullable()->after('external_inspection_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_proposals', function (Blueprint $table) {
            $columns = ['external_proposal_id', 'external_inspection_id', 'external_ref', 'source_system'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('pengajuan_proposals', $col)) {
                    if ($col === 'external_ref') {
                        $table->dropUnique(['external_ref']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
