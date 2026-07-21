<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'asal_event',
        'nama_event',
        'tanggal_event',
        'jam_mulai',
        'jam_selesai',
        'pic',
        'no_whatsapp',
    ];
}
