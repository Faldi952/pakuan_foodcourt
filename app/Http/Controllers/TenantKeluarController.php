<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use Illuminate\Http\Request;

class TenantKeluarController extends Controller
{
    public function index()
    {
        $tenants = TenantKeluar::with('tenantMasuk')->get();
        return view('admin.tenant-keluar.index', compact('tenants'));
    }

    public function create()
    {
        // Ambil semua tenant masuk yang belum keluar
        $tenantMasuks = TenantMasuk::whereDoesntHave('tenantKeluar')->get();
        return view('admin.tenant-keluar.create', compact('tenantMasuks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $tenantMasuk = TenantMasuk::find($request->tenant_masuk_id);

        $tenantKeluarData = [
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'nama_tenant' => $tenantMasuk->nama_tenant,
            'kode_tenant' => $tenantMasuk->kode_tenant,
            'tanggal_keluar' => $request->tanggal_keluar,
            'keterangan' => $request->keterangan,
        ];

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tk_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $tenantKeluarData['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_admin_base64')) {
            $image_parts = explode(";base64,", $request->ttd_admin_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tk_admin_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $tenantKeluarData['ttd_admin_path'] = 'storage/ttd/' . $fileName;
            }
        }

        $tenantKeluar = TenantKeluar::create($tenantKeluarData);

        // PINDAHKAN MENU KE REKOMENDASI
        $menus = $tenantMasuk->menus;
        foreach ($menus as $m) {
            \App\Models\MenuRekomendasi::create([
                'nama_menu' => $m->nama_menu,
                'harga_menu' => $m->harga_menu,
                'jenis_menu' => $m->jenis_menu,
                'kategori_menu' => $m->kategori_menu,
                'foto_menu_path' => $m->foto_menu_path,
                'asal_tenant_nama' => $tenantMasuk->nama_tenant,
            ]);
        }

        return redirect()->route('admin.tenant-keluar.index')->with('success', 'Tenant keluar berhasil ditambahkan.');
    }

    public function edit(TenantKeluar $tenantKeluar)
    {
        // Ambil semua tenant masuk (termasuk yang sudah keluar)
        $tenantMasuks = TenantMasuk::all();
        return view('admin.tenant-keluar.edit', compact('tenantKeluar', 'tenantMasuks'));
    }

    public function update(Request $request, TenantKeluar $tenantKeluar)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $tenantMasuk = TenantMasuk::find($request->tenant_masuk_id);

        $tenantKeluarData = [
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'nama_tenant' => $tenantMasuk->nama_tenant,
            'kode_tenant' => $tenantMasuk->kode_tenant,
            'tanggal_keluar' => $request->tanggal_keluar,
            'keterangan' => $request->keterangan,
        ];

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tk_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);

                // Hapus TTD Lama
                if ($tenantKeluar->ttd_tenant_path) {
                    $oldPath = public_path($tenantKeluar->ttd_tenant_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $tenantKeluar->ttd_tenant_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $tenantKeluarData['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_admin_base64')) {
            $image_parts = explode(";base64,", $request->ttd_admin_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tk_admin_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);

                // Hapus TTD Lama
                if ($tenantKeluar->ttd_admin_path) {
                    $oldPath = public_path($tenantKeluar->ttd_admin_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $tenantKeluar->ttd_admin_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $tenantKeluarData['ttd_admin_path'] = 'storage/ttd/' . $fileName;
            }
        }

        $tenantKeluar->update($tenantKeluarData);

        return redirect()->route('admin.tenant-keluar.index')->with('success', 'Tenant keluar berhasil diperbarui.');
    }

    public function destroy(TenantKeluar $tenantKeluar)
    {
        $tenantKeluar->delete();

        return redirect()->route('admin.tenant-keluar.index')->with('success', 'Tenant keluar berhasil dihapus.');
    }
    public function print(TenantKeluar $tenantKeluar)
    {
        $tenantKeluar->load('tenantMasuk');
        return view('admin.tenant-keluar.print', compact('tenantKeluar'));
    }
}
