<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratKeputusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'alasan_keluar',
        'nominal_piutang',
        'ttd_admin_path',
    ];

    public function tenantMasuk()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }
}
