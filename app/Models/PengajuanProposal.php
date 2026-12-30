<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanProposal extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'reviewed_signatures' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(PengajuanProposalItem::class);
    }

    public function proposalAcc()
    {
        return $this->hasOne(ProposalAcc::class, 'pengajuan_proposal_id');
    }

    /**
     * Generate nomor proposal otomatis dengan format PROP-YYYYMMDD-0001
     * (seragam dengan format ACC-YYYYMMDD-0001).
     */
    public static function generateNoProposal(?string $date = null): string
    {
        $datePart = $date ? date('Ymd', strtotime($date)) : date('Ymd');
        $nextSeq = ((int) static::max('id')) + 1;
        $candidate = 'PROP-' . $datePart . '-' . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        if (\Illuminate\Support\Facades\Schema::hasColumn('pengajuan_proposals', 'no_proposal')) {
            while (static::where('no_proposal', $candidate)->exists()) {
                $nextSeq++;
                $candidate = 'PROP-' . $datePart . '-' . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
            }
        }

        return $candidate;
    }

    public function getDisplayNoProposalAttribute(): string
    {
        if (!empty($this->no_proposal)) {
            return $this->no_proposal;
        }

        $datePart = $this->date
            ? date('Ymd', strtotime($this->date))
            : ($this->created_at ? $this->created_at->format('Ymd') : date('Ymd'));

        return 'PROP-' . $datePart . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }
}
