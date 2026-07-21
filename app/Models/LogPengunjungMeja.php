<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPengunjungMeja extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_meja', 
        'ip_address', 
        'user_agent', 
        'session_id', 
        'aktivitas',
        'last_seen_at'
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];
}
