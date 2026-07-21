<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderHistory extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = true;

    // Opsional: Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }
}
