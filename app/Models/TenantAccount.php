<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ Tambah ini
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantAccount extends Authenticatable // ✅ Ubah extends jadi Authenticatable
{
    protected $fillable = ['tenant_masuk_id', 'password', 'status'];
    protected $hidden = ['password', 'remember_token']; // ✅ tambahkan remember_token

    // Relasi
    public function tenantMasuk(): BelongsTo
    {
        return $this->belongsTo(TenantMasuk::class);
    }

    // Mutator
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    // ✅ Tambahkan ini: Laravel butuh method ini untuk "remember me"
    public function getAuthPassword()
    {
        return $this->password;
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}
