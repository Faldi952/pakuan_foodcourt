<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanProposalItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function proposal()
    {
        return $this->belongsTo(PengajuanProposal::class, 'pengajuan_proposal_id');
    }
}
