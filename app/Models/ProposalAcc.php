<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalAcc extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'tanggal_acc' => 'date',
        'total_acc' => 'decimal:2',
    ];

    public function pengajuanProposal()
    {
        return $this->belongsTo(PengajuanProposal::class, 'pengajuan_proposal_id');
    }

    public function items()
    {
        return $this->hasMany(ProposalAccItem::class, 'proposal_acc_id');
    }

    public function getOriginalTotalAttribute()
    {
        return $this->pengajuanProposal ? $this->pengajuanProposal->items->sum('total') : 0;
    }

    public function getSelisihAttribute()
    {
        return $this->original_total - $this->total_acc;
    }

    public function getStatusSelisihAttribute()
    {
        $selisih = $this->selisih;
        if ($selisih > 0) {
            return 'lebih'; // Uang lebih, harus dikembalikan
        } elseif ($selisih < 0) {
            return 'kurang'; // Uang kurang
        } else {
            return 'pas'; // Pas
        }
    }
}
