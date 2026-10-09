<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloorPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grid_width',
        'grid_height',
        'layout_data',
        'is_active',
    ];

    protected $casts = [
        'layout_data' => 'array',
        'is_active' => 'boolean',
        'grid_width' => 'integer',
        'grid_height' => 'integer',
    ];
}
