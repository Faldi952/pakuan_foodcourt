<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaAcara extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_berita_acara', 'nama_tenant', 'kode_tenant', 'jenis_berita_acara',
        'tanggal', 'keterangan', 'status_admin', 'status_mo', 'status_gm',
        'catatan_admin', 'catatan_mo', 'catatan_gm', 'final_status',
        'mo_approved_at', 'gm_approved_at' // <--- Tambahkan ini
    ];

    protected $casts = [
        'tanggal' => 'date',
        'final_status' => 'boolean',
        'mo_approved_at' => 'datetime', // <--- Tambahkan ini
        'gm_approved_at' => 'datetime', // <--- Tambahkan ini
    ];

    public function getOverallStatusAttribute()
    {
        if ($this->status_admin === 'rejected' || $this->status_mo === 'rejected' || $this->status_gm === 'rejected') {
            return 'Rejected';
        }

        if ($this->status_admin === 'approved' && $this->status_mo === 'approved' && $this->status_gm === 'approved') {
            return 'Approved';
        }

        return 'Pending';
    }
}
