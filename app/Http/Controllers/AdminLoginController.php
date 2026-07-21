<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Izinkan jika punya role admin/mo/gm/spv ATAU jika user ini punya hak akses modul spesifik
            $hasAnyFeature = \DB::table('app_feature_user')->where('user_id', Auth::id())->exists();

            if (in_array(Auth::user()->role, ['admin', 'mo', 'gm', 'spv']) || $hasAnyFeature) {
                return redirect()->intended('/admin/dashboard');
            } else {
                Auth::logout();
                return back()->withErrors([
                    'role' => 'Akses ditolak. Anda tidak memiliki izin untuk modul apapun.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
