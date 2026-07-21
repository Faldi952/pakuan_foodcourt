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
}
