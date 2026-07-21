<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiMeja extends Model
{
    use HasFactory;

    protected $fillable = ['no_meja', 'status', 'last_active_at'];

    protected $casts = [
        'last_active_at' => 'datetime',
    ];
}
