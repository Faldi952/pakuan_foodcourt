<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuSubmission;
use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\MenuVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminMenuSubmissionController extends Controller
{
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

    private function saveMenuVariantsAndToppings(MenuTenant $menu, array $item): void
    {
        if (!empty($item['variants']) && is_array($item['variants'])) {
            foreach ($item['variants'] as $v) {
                $tipe = $v['tipe'] ?? 'varian';

                $varianModel = MenuVariant::create([
                    'menu_tenant_id' => $menu->id,
                    'parent_id'      => null,
                    'nama_varian'    => $v['nama_varian'],
                    'harga'          => $v['harga'] ?? 0,
                    'tipe'           => $tipe,
                ]);

                if (!empty($v['ukurans']) && is_array($v['ukurans'])) {
                    foreach ($v['ukurans'] as $u) {
                        MenuVariant::create([
                            'menu_tenant_id' => $menu->id,
                            'parent_id'      => $varianModel->id,
                            'nama_varian'    => $u['nama_ukuran'] ?? $u['nama_varian'],
                            'harga'          => $u['harga'] ?? 0,
                            'tipe'           => 'ukuran',
                        ]);
                    }
                }
            }
        }

        if (!empty($item['toppings']) && is_array($item['toppings'])) {
            foreach ($item['toppings'] as $t) {
                MenuVariant::create([
                    'menu_tenant_id' => $menu->id,
                    'parent_id'      => null,
                    'nama_varian'    => $t['nama_topping'] ?? $t['nama_varian'],
                    'harga'          => $t['harga'] ?? 0,
                    'tipe'           => 'addon',
                ]);
            }
        }
    }

    /**
     * Tampilkan daftar antrean pengajuan menu.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = MenuSubmission::with(['tenant', 'reviewer'])
            ->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $submissions = $query->paginate(15);
        $pendingCount = MenuSubmission::where('status', 'pending')->count();
        $testFoodCount = MenuSubmission::where('status', 'test_food')->count();

        return view('admin.pengajuan-menu.index', compact('submissions', 'status', 'pendingCount', 'testFoodCount'));
    }

    /**
     * Tampilkan review detail satu pengajuan.
     */
    public function show($id)
    {
        $submission = MenuSubmission::with(['tenant', 'reviewer'])->findOrFail($id);
        $menus = $submission->payload_json ?? [];

        return view('admin.pengajuan-menu.show', compact('submission', 'menus'));
    }

    /**
     * Ubah status pengajuan menjadi Test Food.
     */
    public function testFood(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $submission = MenuSubmission::findOrFail($id);

        if (($submission->payload_json[0]['action_type'] ?? null) === 'pindah_lokasi') {
            return back()->with('error', 'Pengajuan pindah lokasi tidak menggunakan tahap Test Food.');
        }

        if ($submission->status === 'approved') {
            return back()->with('error', 'Pengajuan ini sudah disetujui (ACC) sebelumnya.');
        }

        $submission->update([
            'status'        => 'test_food',
            'catatan_admin' => $request->catatan_admin ?: 'Dijadwalkan untuk tahap Test Food oleh manajemen.',
            'reviewed_by'   => Auth::id(),
            'reviewed_at'   => now(),
        ]);

        return redirect()->route('admin.pengajuan-menu.show', $submission->id)
            ->with('success', 'Status pengajuan berhasil diubah menjadi TEST FOOD!');
    }

    /**
     * Setujui (ACC) pengajuan & terapkan ke menu resmi tenant.
     */
    public function approve(Request $request, $id)
    {
        $submission = MenuSubmission::findOrFail($id);

        if ($submission->status === 'approved') {
            return back()->with('error', 'Pengajuan ini sudah pernah disetujui (ACC) sebelumnya.');
        }

        if (($submission->payload_json[0]['action_type'] ?? null) === 'pindah_lokasi') {
            $request->validate(['catatan_admin' => 'required|string|max:500']);
            $submission->update([
                'status' => 'approved',
                'catatan_admin' => $request->catatan_admin,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            return redirect()->route('admin.pengajuan-menu.show', $submission->id)
                ->with('success', 'Pengajuan pindah lokasi disetujui. Atur penempatan unit dan kontrak melalui administrasi tenant.');
        }

        $tenant = TenantMasuk::findOrFail($submission->tenant_masuk_id);

        DB::beginTransaction();
        try {
            if ($submission->foto_tenant_path) {
                $tenant->update([
                    'foto_tenant_path' => $submission->foto_tenant_path
                ]);
            }

            $menusPayload = $submission->payload_json ?? [];
            $firstActionType = $menusPayload[0]['action_type'] ?? null;

            // Cek apakah pengajuan ini bertipe granular dari Dashboard Tenant (tambah_menu / ganti_menu / hapus_menu)
            if (in_array($firstActionType, ['tambah_menu', 'ganti_menu', 'hapus_menu'])) {
                foreach ($menusPayload as $item) {
                    $act = $item['action_type'] ?? 'tambah_menu';

                    if ($act === 'hapus_menu') {
                        $targetMenu = null;
                        if (!empty($item['target_menu_id'])) {
                            $targetMenu = MenuTenant::where('id', $item['target_menu_id'])
                                ->where('tenant_masuk_id', $tenant->id)
                                ->first();
                        }
                        if (!$targetMenu && !empty($item['nama_menu'])) {
                            $targetMenu = MenuTenant::where('tenant_masuk_id', $tenant->id)
                                ->where('nama_menu', $item['nama_menu'])
                                ->first();
                        }
                        if ($targetMenu) {
                            $targetMenu->variants()->delete();
                            $targetMenu->delete();
                        }
                    } elseif ($act === 'ganti_menu') {
                        $targetMenu = null;
                        if (!empty($item['target_menu_id'])) {
                            $targetMenu = MenuTenant::where('id', $item['target_menu_id'])
                                ->where('tenant_masuk_id', $tenant->id)
                                ->first();
                        }

                        if ($targetMenu) {
                            $targetMenu->update([
                                'nama_menu'      => $item['nama_menu'],
                                'harga_menu'     => $item['harga_menu'] ?? 0,
                                'jenis_menu'     => $item['jenis_menu'] ?: '-',
                                'kategori_menu'  => $item['kategori_menu'] ?: '-',
                                'foto_menu_path' => $item['foto_path'] ?? $targetMenu->foto_menu_path,
                            ]);
                            $targetMenu->variants()->delete();
                            $this->saveMenuVariantsAndToppings($targetMenu, $item);
                        } else {
                            $newMenu = MenuTenant::create([
                                'tenant_masuk_id' => $tenant->id,
                                'nama_menu'       => $item['nama_menu'],
                                'harga_menu'      => $item['harga_menu'] ?? 0,
                                'jenis_menu'      => $item['jenis_menu'] ?: '-',
                                'kategori_menu'   => $item['kategori_menu'] ?: '-',
                                'foto_menu_path'  => $item['foto_path'] ?? null,
                            ]);
                            $this->saveMenuVariantsAndToppings($newMenu, $item);
                        }
                    } else {
                        // tambah_menu
                        $newMenu = MenuTenant::create([
                            'tenant_masuk_id' => $tenant->id,
                            'nama_menu'       => $item['nama_menu'],
                            'harga_menu'      => $item['harga_menu'] ?? 0,
                            'jenis_menu'      => $item['jenis_menu'] ?: '-',
                            'kategori_menu'   => $item['kategori_menu'] ?: '-',
                            'foto_menu_path'  => $item['foto_path'] ?? null,
                        ]);
                        $this->saveMenuVariantsAndToppings($newMenu, $item);
                    }
                }
            } else {
                // Full catalog sync (dari form pengajuan publik penuh)
                foreach ($tenant->menus as $oldMenu) {
                    $oldMenu->variants()->delete();
                    $oldMenu->delete();
                }

                foreach ($menusPayload as $item) {
                    $menu = MenuTenant::create([
                        'tenant_masuk_id' => $tenant->id,
                        'nama_menu'       => $item['nama_menu'],
                        'harga_menu'      => $item['harga_menu'] ?? 0,
                        'jenis_menu'      => $item['jenis_menu'] ?: '-',
                        'kategori_menu'   => $item['kategori_menu'] ?: '-',
                        'foto_menu_path'  => $item['foto_path'] ?? null,
                    ]);
                    $this->saveMenuVariantsAndToppings($menu, $item);
                }
            }

            $submission->update([
                'status'        => 'approved',
                'catatan_admin' => $request->catatan_admin,
                'reviewed_by'   => Auth::id(),
                'reviewed_at'   => now(),
            ]);

            DB::commit();
            $this->clearLandingCache($tenant->id);

            return redirect()->route('admin.pengajuan-menu.show', $submission->id)
                ->with('success', 'Pengajuan menu berhasil DI-ACC! Perubahan menu resmi tenant telah diterapkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyetujui menu: ' . $e->getMessage());
        }
    }

    /**
     * Tolak (Tidak ACC) pengajuan menu.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $submission = MenuSubmission::findOrFail($id);

        $submission->update([
            'status'        => 'rejected',
            'catatan_admin' => $request->catatan_admin,
            'reviewed_by'   => Auth::id(),
            'reviewed_at'   => now(),
        ]);

        return redirect()->route('admin.pengajuan-menu.show', $submission->id)
            ->with('success', 'Pengajuan menu telah ditandai TIDAK ACC (Ditolak) beserta catatan.');
    }
}
