<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pembayaran',
        'invoice_id',
        'nama_tenant',
        'kode_tenant',
        'jumlah_dibayar',
        'tanggal_pembayaran',
        'metode_pembayaran',
        'keterangan',
        'bukti_pembayaran_path', // Tambahkan ini
    ];

    protected $casts = [
        'jumlah_dibayar' => 'decimal:2',
        'tanggal_pembayaran' => 'date',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
