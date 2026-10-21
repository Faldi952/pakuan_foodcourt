<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TenantMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pemilik',
        'no_whatsapp',
        'ktp_path',
        'nama_tenant',
        'kode_tenant',
        'tanggal_sewa',
        'foto_tenant_path',
        'is_open',
        'is_wa_active',
        'priority',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'is_open'      => 'boolean',
        'is_wa_active' => 'boolean',
    ];

    // --- LOGIKA OTOMATIS TUTUP JAM 18:00 ---
    public function getIsOpenAttribute($value)
    {
        static $jakartaHour = null;

        // 1. Ambil waktu sekarang (Asia/Jakarta) cukup 1x per request agar ringan
        if ($jakartaHour === null) {
            $jakartaHour = (int) Carbon::now('Asia/Jakarta')->hour;
        }

        // 2. Jika jam sekarang >= 18 (Jam 6 Sore), Paksa Return 0 (Tutup)
        if ($jakartaHour >= 18) {
            return 0;
        }

        // 3. Jika belum jam 18, kembalikan nilai asli dari database
        return $value;
    }

    public function menus()
    {
        // Pastikan file model 'MenuTenant.php' benar-benar ada
        return $this->hasMany(MenuTenant::class);
    }

    public function barangs()
    {
        // Pastikan file model 'BarangTenant.php' benar-benar ada
        return $this->hasMany(BarangTenant::class);
    }

    // Relasi ke JenisTenant berdasarkan awalan kode_tenant
    public function jenisTenant()
    {
        $kodePrefix = substr($this->kode_tenant, 0, 2); // Ambil 2 karakter pertama dari kode_tenant
        return $this->belongsTo(JenisTenant::class, 'kode_tenant', 'kode_tenant')
            ->where('kode_tenant', $kodePrefix);
    }
    public function kontrakSewa()
    {
        return $this->hasOne(KontrakSewa::class, 'tenant_masuk_id');
    }
    public function account()
    {
        return $this->hasOne(TenantAccount::class);
    }
    public function tenantKeluar()
    {
        // Relasi: Satu data TenantMasuk memiliki satu data TenantKeluar
        // Pastikan 'tenant_masuk_id' adalah nama kolom foreign key di tabel tenant_keluars
        return $this->hasOne(TenantKeluar::class, 'tenant_masuk_id');
    }
    public function barangLelangs()
    {
        return $this->hasMany(BarangLelang::class, 'tenant_id');
    }


}
