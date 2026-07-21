<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_invoice',
        'nama_tenant',
        'kode_tenant',
        'jumlah_tagihan',
        'tanggal_jatuh_tempo',
        'status',
        'periode',
        'tenant_masuk_id',
        'bulan',
        'tahun',
    ];

    protected $casts = [
        'jumlah_tagihan' => 'decimal:2',
        'tanggal_jatuh_tempo' => 'date',
    ];

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function tenantMasuk()
    {
        return $this->belongsTo(TenantMasuk::class);
    }
}
