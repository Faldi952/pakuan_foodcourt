<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuRekomendasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
        'harga_menu',
        'jenis_menu',
        'kategori_menu',
        'foto_menu_path',
        'asal_tenant_nama',
    ];
}
