<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TenantMasuk;
use App\Models\TenantAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantAccountController extends Controller
{
    public function index()
    {
        $accounts = TenantAccount::with('tenantMasuk')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.tenant-accounts.index', compact('accounts'));
    }

    public function create()
    {
        // Hanya tenant yang belum punya akun & masih aktif (belum keluar)
        $availableTenants = TenantMasuk::whereDoesntHave('account')
            ->whereDoesntHave('tenantKeluar') // belum keluar
            ->get(['id', 'nama_tenant']);

        return view('admin.tenant-accounts.create', compact('availableTenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        TenantAccount::create([
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'password' => $request->password,
            'status' => 'aktif',
        ]);

        return redirect()->route('admin.tenant-accounts.index')
            ->with('success', 'Akun tenant berhasil dibuat.');
    }

    public function edit(TenantAccount $tenantAccount)
    {
        $availableTenants = TenantMasuk::where(function ($query) use ($tenantAccount) {
                $query->whereDoesntHave('account')
                      ->orWhere('id', $tenantAccount->tenant_masuk_id);
            })
            ->whereDoesntHave('tenantKeluar')
            ->get(['id', 'nama_tenant']);

        return view('admin.tenant-accounts.edit', compact('tenantAccount', 'availableTenants'));
    }

    public function update(Request $request, TenantAccount $tenantAccount)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'password' => 'nullable|string|min:6|confirmed',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = [
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $tenantAccount->update($data);

        return redirect()->route('admin.tenant-accounts.index')
            ->with('success', 'Akun tenant berhasil diperbarui.');
    }

    public function destroy(TenantAccount $tenantAccount)
    {
        $tenantAccount->delete();
        return redirect()->route('admin.tenant-accounts.index')
            ->with('success', 'Akun tenant berhasil dihapus.');
    }
}
