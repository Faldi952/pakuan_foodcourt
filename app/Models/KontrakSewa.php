<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontrakSewa extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
    ];

    public function tenantMasuk()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }
}
