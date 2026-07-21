<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceContact extends Model
{
    protected $fillable = ['nama', 'no_whatsapp', 'is_active'];
}
