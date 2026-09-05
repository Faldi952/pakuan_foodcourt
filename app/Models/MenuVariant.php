<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_tenant_id',
        'nama_varian',
        'harga',
        'tipe',
    ];

    protected $casts = [
        'harga' => 'integer',
    ];

    public function menuTenant()
    {
        return $this->belongsTo(MenuTenant::class, 'menu_tenant_id');
    }
}
