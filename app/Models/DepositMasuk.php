<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_deposit',
        'nama_tenant',
        'kode_tenant',
        'jumlah_deposit',
        'tanggal_masuk',
        'keterangan',
        'bukti_transaksi_path',
    ];

    protected $casts = [
        'jumlah_deposit' => 'decimal:2',
        'tanggal_masuk' => 'date',
    ];
}
