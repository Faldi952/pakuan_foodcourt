<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_masuk_id',
        'nama_pengaju',
        'no_whatsapp',
        'catatan_tenant',
        'foto_tenant_path',
        'status',
        'catatan_admin',
        'reviewed_by',
        'reviewed_at',
        'payload_json',
    ];

    protected $casts = [
        'payload_json' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(TenantMasuk::class, 'tenant_masuk_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
