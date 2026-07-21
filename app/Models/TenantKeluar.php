<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'nama_tenant',
        'kode_tenant',
        'tanggal_keluar',
        'keterangan',
        'ttd_tenant_path',
        'ttd_admin_path',
    ];

    public function tenantMasuk()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }
}
