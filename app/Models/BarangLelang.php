<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangLelang extends Model
{
    // Tambahkan baris ini agar Laravel tahu kolom mana yang boleh diisi
    protected $fillable = [
        'tenant_id',
        'nama_barang',
        'kategori', // Tambahkan ini
        'spesifikasi',
        'harga_baru',
        'harga_second',
        'kelayakan',
        'foto',
        'status',
        'harga_lelang',
        'pembeli'
    ];
    // Relasi ke TenantMasuk (Opsional tapi disarankan)
    public function tenant()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_id');
    }
    public function tawarans()
    {
        return $this->hasMany(TawaranLelang::class, 'barang_lelang_id');
    }
}
