<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangTenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'nama_barang',
        'jumlah_barang',
        'listrik',
        'foto_barang',
    ];

    public function tenant()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }
}
