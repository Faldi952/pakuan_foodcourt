<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTenant extends Model
{
   protected $appends = ['total_harga'];

    public function getTotalHargaAttribute()
    {
        return $this->jumlah_tenant * $this->harga_sewa;
    }

    // Opsional: Rupiah format helper (bisa dipakai di Blade)
    public function getHargaSewaRupiahAttribute()
    {
        return 'Rp ' . number_format($this->harga_sewa, 0, ',', '.');
    }

    public function getTotalHargaRupiahAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
    use HasFactory;

    protected $fillable = [
        'kode_tenant',
        'jenis_tenant',
        'jumlah_tenant',
        'harga_sewa',
    ];

    protected $casts = [
        'jumlah_tenant' => 'integer',
        'harga_sewa' => 'decimal:2',
    ];

    public function tenants()
    {
        return $this->hasMany(TenantMasuk::class, 'kode_tenant', 'kode_tenant');
    }

    public function getJumlahTenantAktifAttribute()
    {
        return $this->tenants()->whereDoesntHave('tenantKeluar')->count();
    }
}
