<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuTenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'nama_menu',
        'harga_menu',     
        'jenis_menu',
        'kategori_menu',
        'foto_menu_path',
    ];

    protected $casts = [
        'foto_menu_path' => 'string',
    ];

    public function tenant()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }

    public function variants()
    {
        return $this->hasMany(MenuVariant::class, 'menu_tenant_id');
    }
}
