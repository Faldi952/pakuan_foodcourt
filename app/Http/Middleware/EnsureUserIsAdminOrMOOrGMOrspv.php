<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdminOrMOOrGMOrspv
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $hasAnyFeature = \DB::table('app_feature_user')->where('user_id', $user->id)->exists();

        if (!Auth::check() || (!in_array($user->role, ['admin', 'mo', 'gm','spv']) && !$hasAnyFeature)) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
