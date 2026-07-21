<?php

namespace App\Http\Controllers;

use App\Models\TenantAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TenantAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.dashboard');
        }
        return view('tenant.login');
    }

    public function login(Request $request)
    {
        // ✅ Validasi pakai nama_tenant
        $request->validate([
            'nama_tenant' => 'required|string',
            'password' => 'required|string',
        ]);

        // ✅ Cari berdasarkan nama_tenant
        $account = TenantAccount::whereHas('tenantMasuk', function ($query) use ($request) {
            $query->where('nama_tenant', $request->nama_tenant);
        })->first();

        // ✅ Validasi akun & password
        if (! $account || ! Hash::check($request->password, $account->password)) {
            throw ValidationException::withMessages([
                'nama_tenant' => ['Nama tenant atau password salah.'], // ✅ pesan sesuai field
            ]);
        }

        if ($account->status !== 'aktif') {
            throw ValidationException::withMessages([
                'nama_tenant' => ['Akun Anda tidak aktif. Hubungi admin.'],
            ]);
        }

        Auth::guard('tenant')->login($account, $request->boolean('remember'));
        return redirect()->intended(route('tenant.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('tenant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('tenant.login');
    }
}
