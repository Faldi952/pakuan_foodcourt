<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppFeatureRole extends Model
{
    protected $table = 'feature_role';
    protected $fillable = ['app_feature_id', 'role'];
}
