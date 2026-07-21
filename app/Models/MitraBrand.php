<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraBrand extends Model
{
    use HasFactory;

    protected $table = 'mitra_brands';

    protected $fillable = [
        'nama_brand',
        'logo_path',
        'status_aktif',
        'urutan',
    ];
}
