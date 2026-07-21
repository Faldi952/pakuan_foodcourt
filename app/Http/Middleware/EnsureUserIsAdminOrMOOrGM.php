<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsAdminOrMOOrGM
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'mo', 'gm'])) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
