<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_tenant',
        'saldo_awal',
        'total_masuk',
        'total_keluar',
        'saldo_akhir',
    ];

    protected $casts = [
        'saldo_awal' => 'decimal:2',
        'total_masuk' => 'decimal:2',
        'total_keluar' => 'decimal:2',
        'saldo_akhir' => 'decimal:2',
    ];
}
