<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppFeature extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'is_active', 'description'];

    public function roles()
    {
        return $this->hasMany(AppFeatureRole::class, 'app_feature_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'app_feature_user');
    }

    public static function isActive($slug)
    {
        $feature = self::where('slug', $slug)->first();
        
        // Jika fitur tidak terdaftar di database, sembunyikan saja (strict mode)
        if (!$feature) return false; 

        // Jika fitur dimatikan secara global
        if (!$feature->is_active) return false;

        $user = auth()->user();
        if (!$user) return false;

        // Cek apakah user ini terdaftar langsung di fitur ini
        return \DB::table('app_feature_user')
            ->where('app_feature_id', $feature->id)
            ->where('user_id', $user->id)
            ->exists();
    }
}
