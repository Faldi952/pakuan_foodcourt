<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_deposit_keluar',
        'nama_tenant',
        'kode_tenant',
        'jumlah_keluar',
        'tanggal_keluar',
        'jenis_keluar', // Tambahkan ini
        'keterangan',
        'bukti_transaksi_path',
        'ttd_tenant_path',
        'ttd_admin_path',
    ];

    protected $casts = [
        'jumlah_keluar' => 'decimal:2',
        'tanggal_keluar' => 'date',
    ];
}
