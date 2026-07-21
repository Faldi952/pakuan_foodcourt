<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TawaranLelang extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'barang_lelang_id',
        'nama_penawar',
        'whatsapp',
        'nominal_tawaran',
    ];

    // Jangan lupa tambahkan relasi balik ke BarangLelang jika diperlukan
    public function barangLelang()
    {
        return $this->belongsTo(BarangLelang::class);
    }
}
