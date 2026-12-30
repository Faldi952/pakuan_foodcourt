<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('pengajuan_proposals', 'no_proposal')) {
            Schema::table('pengajuan_proposals', function (Blueprint $table) {
                $table->string('no_proposal')->nullable()->unique()->after('id');
            });
        }

        // Backfill data lama yang belum memiliki no_proposal
        $rows = DB::table('pengajuan_proposals')
            ->whereNull('no_proposal')
            ->orWhere('no_proposal', '')
            ->orderBy('id')
            ->get(['id', 'date', 'created_at']);

        foreach ($rows as $row) {
            $dateStr = $row->date
                ? date('Ymd', strtotime($row->date))
                : ($row->created_at ? date('Ymd', strtotime($row->created_at)) : date('Ymd'));

            $noProposal = 'PROP-' . $dateStr . '-' . str_pad((string) $row->id, 4, '0', STR_PAD_LEFT);

            DB::table('pengajuan_proposals')
                ->where('id', $row->id)
                ->update(['no_proposal' => $noProposal]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pengajuan_proposals', 'no_proposal')) {
            Schema::table('pengajuan_proposals', function (Blueprint $table) {
                $table->dropUnique(['no_proposal']);
                $table->dropColumn('no_proposal');
            });
        }
    }
};
