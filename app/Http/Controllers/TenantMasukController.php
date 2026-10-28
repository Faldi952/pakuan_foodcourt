<?php

namespace App\Http\Controllers;

use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\JenisMenu;
use App\Models\MenuTenant;
use App\Models\BarangTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class TenantMasukController extends Controller
{
    /**
     * Hapus semua cache landing page yang berkaitan dengan data tenant.
     * Dipanggil setiap kali admin menambah, edit, atau hapus tenant.
     */
    private function clearLandingCache(?int $tenantId = null): void
    {
        Cache::forget('landing.featured_tenants');
        Cache::forget('landing.daftar_tenant');
        Cache::forget('landing.daftar_tenant.v2');
        Cache::forget('landing.info_sewa');
        if ($tenantId) {
            Cache::forget("landing.tenant.{$tenantId}");
            Cache::forget("landing.tenant.v2.{$tenantId}");
        }
    }

    public function index(Request $request)
    {
        $query = TenantMasuk::query();

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                ->orWhere('nama_tenant', 'like', "%{$search}%")
                ->orWhere('kode_tenant', 'like', "%{$search}%");
            });
        }

        $tenants = $query->get();
        return view('admin.tenant-masuk.index', compact('tenants'));
    }

        public function create()
    {
        // Ambil semua jenis tenant
        $jenisTenants = JenisTenant::all();

        // Ambil semua tenant masuk
        $tenantMasuks = \App\Models\TenantMasuk::all();

        // Ambil semua ID tenant yang sudah keluar
        $tenantKeluarIds = \App\Models\TenantKeluar::pluck('tenant_masuk_id')->toArray();

        // Kode tenant yang dianggap "terisi" adalah yang masuk TAPI BELUM KELUAR
        $usedKodeTenants = [];
        foreach ($tenantMasuks as $tenant) {
            if (!in_array($tenant->id, $tenantKeluarIds)) {
                $usedKodeTenants[] = $tenant->kode_tenant;
            }
        }

        // Ambil semua kode tenant dari jenis tenant dan filter yang belum digunakan
        $allKodeTenants = [];
        foreach ($jenisTenants as $jenis) {
            $jumlah = $jenis->jumlah_tenant;
            for ($i = 1; $i <= $jumlah; $i++) {
                $kode = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                if (!in_array($kode, $usedKodeTenants)) {
                    $allKodeTenants[] = [
                        'kode' => $kode,
                        'jenis' => $jenis->jenis_tenant
                    ];
                }
            }
        }

        // Ambil semua jenis menu
        $jenisMenus = \App\Models\JenisMenu::all();

        return view('admin.tenant-masuk.create', compact('allKodeTenants', 'jenisMenus'));
    }

          public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:30',
            'ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'foto_tenant' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',

            // Validasi menu
            'nama_menu' => 'array',
            'harga_menu' => 'array',
            'harga_menu.*' => 'nullable|numeric|min:0',
            'jenis_menu' => 'array',
            'kategori_menu' => 'array',
            'foto_menu' => 'array',
            'foto_menu.*' => 'nullable|image|max:2048',

            // Validasi barang
            'nama_barang' => 'array',
            'jumlah_barang' => 'array',
            'jumlah_barang.*' => 'nullable|integer',
            'listrik' => 'array',
            'listrik.*' => 'nullable|integer',
            'foto_barang' => 'array',
            'foto_barang.*' => 'nullable|image|max:2048',
        ]);

        // 1. Upload file Tenant Utama
        $ktpPath = null;
        if ($request->hasFile('ktp')) {
            $ktpPath = $request->file('ktp')->store('ktp', 'public');
        }

        $fotoTenantPath = null;
        if ($request->hasFile('foto_tenant')) {
            $fotoTenantPath = $request->file('foto_tenant')->store('tenant', 'public');
        }

        // 2. Simpan Data Tenant
        $tenant = TenantMasuk::create([
            'nama_pemilik' => $request->nama_pemilik,
            'no_whatsapp' => $request->no_whatsapp,
            'ktp_path' => $ktpPath,
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'tanggal_sewa' => $request->tanggal_sewa,
            'foto_tenant_path' => $fotoTenantPath,
        ]);

        // 3. Simpan Data Menu
        if ($request->nama_menu) {
            foreach ($request->nama_menu as $index => $nama) {
                if ($nama) {
                    $fotoMenuPath = null;
                    if ($request->hasFile('foto_menu') && isset($request->file('foto_menu')[$index])) {
                        $fotoMenuPath = $request->file('foto_menu')[$index]->store('menu', 'public');
                    }

                    // PERBAIKAN DISINI:
                    // Menggunakan '??' untuk memberi nilai default '-' jika kosong
                    $jenis = $request->jenis_menu[$index] ?? null;
                    if(!$jenis) $jenis = '-'; // Jika null/kosong, isi dengan strip

                    $kategori = $request->kategori_menu[$index] ?? null;
                    if(!$kategori) $kategori = '-'; // Jika null/kosong, isi dengan strip

                    $menuCreated = MenuTenant::create([
                        'tenant_masuk_id' => $tenant->id,
                        'nama_menu' => $nama,
                        'harga_menu' => $request->harga_menu[$index] ?? 0,
                        'jenis_menu' => $jenis,       // <--- Sudah aman dari NULL
                        'kategori_menu' => $kategori, // <--- Sudah aman dari NULL
                        'foto_menu_path' => $fotoMenuPath,
                    ]);

                    // 1. Simpan Varian Rasa & Ukurannya (Model B)
                    if ($request->has('varian_nama') && isset($request->varian_nama[$index])) {
                        foreach ($request->varian_nama[$index] as $vIdx => $vNama) {
                            if (!empty(trim($vNama))) {
                                $varianModel = \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $menuCreated->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($vNama),
                                    'harga'          => $request->varian_harga[$index][$vIdx] ?? 0,
                                    'tipe'           => 'varian',
                                ]);

                                // Simpan sub-ukuran jika ada di dalam rasa ini
                                if ($request->has('ukuran_nama') && isset($request->ukuran_nama[$index][$vIdx])) {
                                    foreach ($request->ukuran_nama[$index][$vIdx] as $uIdx => $uNama) {
                                        if (!empty(trim($uNama))) {
                                            \App\Models\MenuVariant::create([
                                                'menu_tenant_id' => $menuCreated->id,
                                                'parent_id'      => $varianModel->id,
                                                'nama_varian'    => trim($uNama),
                                                'harga'          => $request->ukuran_harga[$index][$vIdx][$uIdx] ?? 0,
                                                'tipe'           => 'ukuran',
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }

                    // 2. Simpan Topping / Addon Menu jika ada
                    if ($request->has('topping_nama') && isset($request->topping_nama[$index])) {
                        foreach ($request->topping_nama[$index] as $tIdx => $tNama) {
                            if (!empty(trim($tNama))) {
                                \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $menuCreated->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($tNama),
                                    'harga'          => $request->topping_harga[$index][$tIdx] ?? 0,
                                    'tipe'           => 'addon',
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // 4. Simpan Data Barang
        if ($request->nama_barang) {
            foreach ($request->nama_barang as $index => $nama) {
                if ($nama) {
                    $fotoBarangPath = null;
                    if ($request->hasFile('foto_barang') && isset($request->file('foto_barang')[$index])) {
                        $fotoBarangPath = $request->file('foto_barang')[$index]->store('barang', 'public');
                    }

                    BarangTenant::create([
                        'tenant_masuk_id' => $tenant->id,
                        'nama_barang'     => $nama,
                        'jumlah_barang'   => $request->jumlah_barang[$index] ?? 0,
                        'listrik'         => $request->listrik[$index] ?? 0,
                        'foto_barang'     => $fotoBarangPath,
                    ]);
                }
            }
        }

        $this->clearLandingCache();
        return redirect()->route('admin.tenant-masuk.index')->with('success', 'Tenant masuk berhasil ditambahkan.');
    }

            public function edit(\App\Models\TenantMasuk $tenantMasuk)
    {
        // Ambil semua jenis tenant
        $jenisTenants = JenisTenant::all();

        // Ambil semua tenant masuk
        $tenantMasuks = \App\Models\TenantMasuk::all();

        // Ambil semua ID tenant yang sudah keluar
        $tenantKeluarIds = \App\Models\TenantKeluar::pluck('tenant_masuk_id')->toArray();

        // Kode tenant yang dianggap "terisi" adalah yang masuk TAPI BELUM KELUAR
        $usedKodeTenants = [];
        foreach ($tenantMasuks as $tenant) {
            if (!in_array($tenant->id, $tenantKeluarIds)) {
                $usedKodeTenants[] = $tenant->kode_tenant;
            }
        }

        // Ambil semua kode tenant dari jenis tenant dan filter yang belum digunakan
        $allKodeTenants = [];
        foreach ($jenisTenants as $jenis) {
            $jumlah = $jenis->jumlah_tenant;
            for ($i = 1; $i <= $jumlah; $i++) {
                $kode = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                // Tambahkan kode tenant yang sedang diedit agar bisa dipilih
                if (!in_array($kode, $usedKodeTenants) || $kode === $tenantMasuk->kode_tenant) {
                    $allKodeTenants[] = [
                        'kode' => $kode,
                        'jenis' => $jenis->jenis_tenant
                    ];
                }
            }
        }

        // Ambil semua jenis menu
        $jenisMenus = \App\Models\JenisMenu::all();

        $tenantMasuk->load(['menus.variants', 'barangs']);
        return view('admin.tenant-masuk.edit', compact('tenantMasuk', 'allKodeTenants', 'jenisMenus'));
    }
         public function update(Request $request, TenantMasuk $tenantMasuk)
    {
        $request->validate([
            'nama_pemilik' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:30',
            'ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'foto_tenant' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',

            // Validasi menu
            'nama_menu' => 'array',
            'harga_menu' => 'array',
            'harga_menu.*' => 'nullable|numeric|min:0',
            'jenis_menu' => 'array',
            'kategori_menu' => 'array',
            'foto_menu' => 'array',
            'foto_menu.*' => 'nullable|image|max:2048',

            // Validasi barang
            'nama_barang' => 'array',
            'jumlah_barang' => 'array',
            'jumlah_barang.*' => 'nullable|integer',
            'listrik' => 'array',
            'listrik.*' => 'nullable|integer',
            'foto_barang' => 'array',
            'foto_barang.*' => 'nullable|image|max:2048',
        ]);

        // 1. Update File Tenant Utama
        $ktpPath = $tenantMasuk->ktp_path;
        if ($request->hasFile('ktp')) {
            if ($tenantMasuk->ktp_path) Storage::disk('public')->delete($tenantMasuk->ktp_path);
            $ktpPath = $request->file('ktp')->store('ktp', 'public');
        }

        $fotoTenantPath = $tenantMasuk->foto_tenant_path;
        if ($request->hasFile('foto_tenant')) {
            if ($tenantMasuk->foto_tenant_path) Storage::disk('public')->delete($tenantMasuk->foto_tenant_path);
            $fotoTenantPath = $request->file('foto_tenant')->store('tenant', 'public');
        }

        $tenantMasuk->update([
            'nama_pemilik' => $request->nama_pemilik,
            'no_whatsapp' => $request->no_whatsapp,
            'ktp_path' => $ktpPath,
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'tanggal_sewa' => $request->tanggal_sewa,
            'foto_tenant_path' => $fotoTenantPath,
        ]);

        // 2. Update Data Menu
        $menuIds = $request->menu_id ?? [];

        // Hapus menu yang sudah dihapus oleh user di form
        $currentMenuIdsInDb = $tenantMasuk->menus()->pluck('id')->toArray();
        $submittedExistingIds = array_filter(array_values($menuIds));
        $menusToDelete = array_diff($currentMenuIdsInDb, $submittedExistingIds);
        if (!empty($menusToDelete)) {
            MenuTenant::whereIn('id', $menusToDelete)->delete();
        }

        // A. Update Menu Lama
        foreach ($menuIds as $index => $id) {
            if (isset($request->nama_menu[$index]) && $request->nama_menu[$index]) {
                $menu = MenuTenant::find($id);
                if ($menu) {
                    $fotoMenuPath = $menu->foto_menu_path;

                    if ($request->hasFile('foto_menu') && isset($request->file('foto_menu')[$index])) {
                        if ($menu->foto_menu_path) Storage::disk('public')->delete($menu->foto_menu_path);
                        $fotoMenuPath = $request->file('foto_menu')[$index]->store('menu', 'public');
                    }

                    // --- PERBAIKAN DI SINI (Default Value) ---
                    $jenis = $request->jenis_menu[$index] ?? null;
                    if(empty($jenis)) $jenis = '-';

                    $kategori = $request->kategori_menu[$index] ?? null;
                    if(empty($kategori)) $kategori = '-';
                    // -----------------------------------------

                    $menu->update([
                        'nama_menu'      => $request->nama_menu[$index],
                        'harga_menu'     => $request->harga_menu[$index] ?? 0,
                        'jenis_menu'     => $jenis,
                        'kategori_menu'  => $kategori,
                        'foto_menu_path' => $fotoMenuPath,
                    ]);

                    // Sync Varian Rasa & Ukurannya serta Topping
                    $menu->variants()->delete();

                    // 1. Varian Rasa & Ukuran
                    if ($request->has('varian_nama') && isset($request->varian_nama[$index])) {
                        foreach ($request->varian_nama[$index] as $vIdx => $vNama) {
                            if (!empty(trim($vNama))) {
                                $varianModel = \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $menu->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($vNama),
                                    'harga'          => $request->varian_harga[$index][$vIdx] ?? 0,
                                    'tipe'           => 'varian',
                                ]);

                                if ($request->has('ukuran_nama') && isset($request->ukuran_nama[$index][$vIdx])) {
                                    foreach ($request->ukuran_nama[$index][$vIdx] as $uIdx => $uNama) {
                                        if (!empty(trim($uNama))) {
                                            \App\Models\MenuVariant::create([
                                                'menu_tenant_id' => $menu->id,
                                                'parent_id'      => $varianModel->id,
                                                'nama_varian'    => trim($uNama),
                                                'harga'          => $request->ukuran_harga[$index][$vIdx][$uIdx] ?? 0,
                                                'tipe'           => 'ukuran',
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }

                    // 2. Topping
                    if ($request->has('topping_nama') && isset($request->topping_nama[$index])) {
                        foreach ($request->topping_nama[$index] as $tIdx => $tNama) {
                            if (!empty(trim($tNama))) {
                                \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $menu->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($tNama),
                                    'harga'          => $request->topping_harga[$index][$tIdx] ?? 0,
                                    'tipe'           => 'addon',
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // B. Tambah Menu Baru (item yang baru ditambah di form edit)
        if ($request->nama_menu) {
            foreach ($request->nama_menu as $index => $nama) {
                // Jika nama ada DAN index ini tidak ada di array menu_id (artinya data baru)
                if ($nama && !isset($menuIds[$index])) {
                    $fotoMenuPath = null;
                    if ($request->hasFile('foto_menu') && isset($request->file('foto_menu')[$index])) {
                        $fotoMenuPath = $request->file('foto_menu')[$index]->store('menu', 'public');
                    }

                    $jenis = $request->jenis_menu[$index] ?? null;
                    if(empty($jenis)) $jenis = '-';

                    $kategori = $request->kategori_menu[$index] ?? null;
                    if(empty($kategori)) $kategori = '-';

                    $newMenu = MenuTenant::create([
                        'tenant_masuk_id' => $tenantMasuk->id,
                        'nama_menu'       => $nama,
                        'harga_menu'      => $request->harga_menu[$index] ?? 0,
                        'jenis_menu'      => $jenis,
                        'kategori_menu'   => $kategori,
                        'foto_menu_path'  => $fotoMenuPath,
                    ]);

                    if ($request->has('varian_nama') && isset($request->varian_nama[$index])) {
                        foreach ($request->varian_nama[$index] as $vIdx => $vNama) {
                            if (!empty(trim($vNama))) {
                                $varianModel = \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $newMenu->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($vNama),
                                    'harga'          => $request->varian_harga[$index][$vIdx] ?? 0,
                                    'tipe'           => 'varian',
                                ]);

                                if ($request->has('ukuran_nama') && isset($request->ukuran_nama[$index][$vIdx])) {
                                    foreach ($request->ukuran_nama[$index][$vIdx] as $uIdx => $uNama) {
                                        if (!empty(trim($uNama))) {
                                            \App\Models\MenuVariant::create([
                                                'menu_tenant_id' => $newMenu->id,
                                                'parent_id'      => $varianModel->id,
                                                'nama_varian'    => trim($uNama),
                                                'harga'          => $request->ukuran_harga[$index][$vIdx][$uIdx] ?? 0,
                                                'tipe'           => 'ukuran',
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }

                    if ($request->has('topping_nama') && isset($request->topping_nama[$index])) {
                        foreach ($request->topping_nama[$index] as $tIdx => $tNama) {
                            if (!empty(trim($tNama))) {
                                \App\Models\MenuVariant::create([
                                    'menu_tenant_id' => $newMenu->id,
                                    'parent_id'      => null,
                                    'nama_varian'    => trim($tNama),
                                    'harga'          => $request->topping_harga[$index][$tIdx] ?? 0,
                                    'tipe'           => 'addon',
                                ]);
                            }
                        }
                    }
                }
            }
        }

        // 3. Update Data Barang
        $barangIds = $request->barang_id ?? [];

        // Hapus barang yang sudah dihapus oleh user di form
        $currentBarangIdsInDb = $tenantMasuk->barangs()->pluck('id')->toArray();
        $submittedBarangIds = array_filter(array_values($barangIds));
        $barangsToDelete = array_diff($currentBarangIdsInDb, $submittedBarangIds);
        if (!empty($barangsToDelete)) {
            BarangTenant::whereIn('id', $barangsToDelete)->delete();
        }

        // A. Update Barang Lama
        foreach ($barangIds as $index => $id) {
            if (isset($request->nama_barang[$index]) && $request->nama_barang[$index]) {
                $barang = BarangTenant::find($id);
                if ($barang) {
                    $fotoBarangPath = $barang->foto_barang;

                    if ($request->hasFile('foto_barang') && isset($request->file('foto_barang')[$index])) {
                        if ($barang->foto_barang) Storage::disk('public')->delete($barang->foto_barang);
                        $fotoBarangPath = $request->file('foto_barang')[$index]->store('barang', 'public');
                    }

                    $barang->update([
                        'nama_barang'   => $request->nama_barang[$index],
                        'jumlah_barang' => $request->jumlah_barang[$index] ?? 0,
                        'listrik'       => $request->listrik[$index] ?? 0,
                        'foto_barang'   => $fotoBarangPath,
                    ]);
                }
            }
        }

        // B. Tambah Barang Baru
        if ($request->nama_barang) {
            foreach ($request->nama_barang as $index => $nama) {
                if ($nama && !isset($barangIds[$index])) {
                    $fotoBarangPath = null;
                    if ($request->hasFile('foto_barang') && isset($request->file('foto_barang')[$index])) {
                        $fotoBarangPath = $request->file('foto_barang')[$index]->store('barang', 'public');
                    }

                    BarangTenant::create([
                        'tenant_masuk_id' => $tenantMasuk->id,
                        'nama_barang'     => $nama,
                        'jumlah_barang'   => $request->jumlah_barang[$index] ?? 0,
                        'listrik'         => $request->listrik[$index] ?? 0,
                        'foto_barang'     => $fotoBarangPath,
                    ]);
                }
            }
        }

        $this->clearLandingCache($tenantMasuk->id);
        return redirect()->route('admin.tenant-masuk.index')->with('success', 'Tenant masuk berhasil diperbarui.');
    }
     public function destroy(TenantMasuk $tenantMasuk)
    {
        // 1. Hapus File KTP & Foto Tenant
        if ($tenantMasuk->ktp_path) Storage::disk('public')->delete($tenantMasuk->ktp_path);
        if ($tenantMasuk->foto_tenant_path) Storage::disk('public')->delete($tenantMasuk->foto_tenant_path);

        // 2. Hapus File Foto Menu
        foreach ($tenantMasuk->menus as $menu) {
            if ($menu->foto_menu_path) {
                Storage::disk('public')->delete($menu->foto_menu_path);
            }
        }

        // 3. Hapus File Foto Barang (TAMBAHAN)
        foreach ($tenantMasuk->barangs as $barang) {
            if ($barang->foto_barang) {
                Storage::disk('public')->delete($barang->foto_barang);
            }
        }

        $tenantId = $tenantMasuk->id;
        $tenantMasuk->delete();
        $this->clearLandingCache($tenantId);
        return redirect()->route('admin.tenant-masuk.index')->with('success', 'Tenant masuk berhasil dihapus.');
    }
    public function show(TenantMasuk $tenantMasuk)
    {
        $tenantMasuk->load(['menus.variants', 'barangs']);
        return view('admin.tenant-masuk.show', compact('tenantMasuk'));
    }

    public function print(TenantMasuk $tenantMasuk)
    {
        $tenantMasuk->load(['menus.variants', 'barangs']);
        return view('admin.tenant-masuk.print', compact('tenantMasuk'));
    }
}
