<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_laporan',
        'tanggal_rusak',
        'nama_kerusakan',
        'lokasi_kerusakan',
        'foto_sebelum_path',
        'solusi',
        'foto_setelah_path',
        'tanggal_pengerjaan',
        'status_proses',
        'status_barang',
        'keterangan',
        'lama_pengerjaan_hari',
    ];

    protected $casts = [
        'jumlah_keluar' => 'decimal:2',
        'tanggal_rusak' => 'date',
        'tanggal_pengerjaan' => 'date',
    ];

    public function getLamaPengerjaanFormattedAttribute()
    {
        if ($this->status_proses === 'sudah_dikerjakan' && $this->lama_pengerjaan_hari) {
            return $this->lama_pengerjaan_hari . ' hari';
        }
        return '-';
    }
}
