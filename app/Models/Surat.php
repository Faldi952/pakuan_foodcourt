<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    // Tambahkan baris ini sesuai dengan kolom di database Anda
    protected $fillable = [
        'jenis_surat_id',
        'nomor_surat',
        'tujuan',
        'perihal',
        'tanggal_surat',
        'isi_surat',
        'ttd_nama',
        'tenant_masuk_id',
        'tampilkan_piutang',
        'ttd_digital_path',
        'tampilkan_ttd_tenant',
        'ttd_tenant_path'
    ];

    public function tenantMasuk()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }

    // Tambahkan relasi agar bisa memanggil nama surat di tabel (Optional tapi disarankan)
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }
}
