<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalAccItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'harga_satuan_pengajuan' => 'decimal:2',
        'harga_satuan_acc' => 'decimal:2',
        'total_acc' => 'decimal:2',
    ];

    public function proposalAcc()
    {
        return $this->belongsTo(ProposalAcc::class, 'proposal_acc_id');
    }

    public function pengajuanProposalItem()
    {
        return $this->belongsTo(PengajuanProposalItem::class, 'pengajuan_proposal_item_id');
    }
}
