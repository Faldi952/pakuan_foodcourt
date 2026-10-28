<?php

namespace App\Http\Controllers;

use App\Models\TenantAccount;
use App\Models\TenantMasuk;
use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\KontrakSewa;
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

        // Ambil daftar tenant aktif yang memiliki akun untuk memudahkan autocomplete di halaman login
        $activeTenants = TenantMasuk::whereHas('account', function ($q) {
                $q->where('status', 'aktif');
            })
            ->whereDoesntHave('tenantKeluar')
            ->orderBy('nama_tenant')
            ->get(['id', 'nama_tenant', 'kode_tenant']);

        return view('tenant.login', compact('activeTenants'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama_tenant' => 'required|string|max:255',
            'password'    => 'required|string',
        ], [
            'nama_tenant.required' => 'Nama tenant atau kode unit wajib diisi.',
            'password.required'    => 'Password wajib diisi.',
        ]);

        $identifier = trim($request->nama_tenant);

        // Cari berdasarkan nama_tenant atau kode_tenant (case-insensitive)
        $accounts = TenantAccount::with('tenantMasuk')
            ->whereHas('tenantMasuk', function ($query) use ($identifier) {
                $query->whereRaw('LOWER(TRIM(nama_tenant)) = ?', [strtolower($identifier)])
                      ->orWhereRaw('LOWER(TRIM(kode_tenant)) = ?', [strtolower($identifier)]);
            })
            ->get();

        // Cocokkan password (mendukung jika ada histori nama tenant yang sama)
        $matchedAccount = null;
        foreach ($accounts as $acc) {
            if (Hash::check($request->password, $acc->password)) {
                $matchedAccount = $acc;
                break;
            }
        }

        // Jika tidak ada yang cocok dengan exact match, fallback ke pencarian akun pertama untuk pesan status
        if (! $matchedAccount) {
            throw ValidationException::withMessages([
                'nama_tenant' => ['Nama/Kode tenant atau password yang Anda masukkan salah.'],
            ]);
        }

        if ($matchedAccount->status !== 'aktif') {
            throw ValidationException::withMessages([
                'nama_tenant' => ['Akun tenant Anda sedang dinonaktifkan. Silakan hubungi Admin Food Court.'],
            ]);
        }

        if (! $matchedAccount->tenantMasuk) {
            throw ValidationException::withMessages([
                'nama_tenant' => ['Data profil tenant tidak ditemukan. Silakan hubungi Admin Food Court.'],
            ]);
        }

        Auth::guard('tenant')->login($matchedAccount, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('tenant.dashboard'));
    }

    public function dashboard()
    {
        $account = Auth::guard('tenant')->user();
        $tenant = $account ? $account->tenantMasuk()->with(['menus.variants', 'barangs'])->first() : null;

        if (! $tenant) {
            Auth::guard('tenant')->logout();
            return redirect()->route('tenant.login')->withErrors([
                'nama_tenant' => 'Sesi berakhir atau data tenant tidak ditemukan.',
            ]);
        }

        $invoices = Invoice::where('tenant_masuk_id', $tenant->id)
            ->orWhere(function ($q) use ($tenant) {
                $q->whereNull('tenant_masuk_id')
                  ->where('nama_tenant', $tenant->nama_tenant);
            })
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $pembayarans = Pembayaran::whereHas('invoice', function ($q) use ($tenant) {
                $q->where('tenant_masuk_id', $tenant->id);
            })
            ->orWhere('nama_tenant', $tenant->nama_tenant)
            ->orderByDesc('tanggal_pembayaran')
            ->take(10)
            ->get();

        $kontrak = KontrakSewa::where('tenant_masuk_id', $tenant->id)
            ->latest()
            ->first();

        return view('tenant.dashboard', compact('tenant', 'account', 'invoices', 'pembayarans', 'kontrak'));
    }

    public function logout(Request $request)
    {
        Auth::guard('tenant')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login')->with('status', 'Anda telah berhasil keluar dari Portal Tenant.');
    }
}

