<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuSubmission;
use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\MenuVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminMenuSubmissionController extends Controller
{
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

        return view('admin.pengajuan-menu.index', compact('submissions', 'status', 'pendingCount'));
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
     * Setujui pengajuan & terapkan ke menu resmi tenant.
     */
    public function approve(Request $request, $id)
    {
        $submission = MenuSubmission::findOrFail($id);

        if ($submission->status === 'approved') {
            return back()->with('error', 'Pengajuan ini sudah pernah disetujui sebelumnya.');
        }

        $tenant = TenantMasuk::findOrFail($submission->tenant_masuk_id);

        DB::beginTransaction();
        try {
            // 1. Update foto gerai/tenant jika ada di pengajuan
            if ($submission->foto_tenant_path) {
                // Pindahkan atau tetapkan ke foto_tenant_path
                $tenant->update([
                    'foto_tenant_path' => $submission->foto_tenant_path
                ]);
            }

            // 2. Hapus menu dan varian lama milik tenant ini untuk digantikan dengan snapshot final yang diajukan
            // (Karena tenant sudah melihat menu lama, mengedit yang salah, menghapus yang tidak ada, dan menambah baru)
            foreach ($tenant->menus as $oldMenu) {
                $oldMenu->variants()->delete();
                $oldMenu->delete();
            }

            // 3. Masukkan menu-menu baru dari payload
            $menusPayload = $submission->payload_json ?? [];

            foreach ($menusPayload as $item) {
                $menu = MenuTenant::create([
                    'tenant_masuk_id' => $tenant->id,
                    'nama_menu' => $item['nama_menu'],
                    'harga_menu' => $item['harga_menu'] ?? 0,
                    'jenis_menu' => $item['jenis_menu'] ?? null,
                    'kategori_menu' => $item['kategori_menu'] ?? null,
                    'foto_menu_path' => $item['foto_path'] ?? null,
                ]);

                // Simpan Varian Rasa & Ukuran di bawahnya
                if (!empty($item['variants']) && is_array($item['variants'])) {
                    foreach ($item['variants'] as $v) {
                        // Jika tipe varian rasa (atau legacy tanpa tipe)
                        $tipe = $v['tipe'] ?? 'varian';
                        
                        $varianModel = MenuVariant::create([
                            'menu_tenant_id' => $menu->id,
                            'parent_id' => null,
                            'nama_varian' => $v['nama_varian'],
                            'harga' => $v['harga'] ?? 0,
                            'tipe' => $tipe,
                        ]);

                        // Simpan sub-ukuran jika ada di dalam varian rasa ini
                        if (!empty($v['ukurans']) && is_array($v['ukurans'])) {
                            foreach ($v['ukurans'] as $u) {
                                MenuVariant::create([
                                    'menu_tenant_id' => $menu->id,
                                    'parent_id' => $varianModel->id,
                                    'nama_varian' => $u['nama_ukuran'] ?? $u['nama_varian'],
                                    'harga' => $u['harga'] ?? 0,
                                    'tipe' => 'ukuran',
                                ]);
                            }
                        }
                    }
                }

                // Simpan Topping / Tambahan Ekstra di menu ini
                if (!empty($item['toppings']) && is_array($item['toppings'])) {
                    foreach ($item['toppings'] as $t) {
                        MenuVariant::create([
                            'menu_tenant_id' => $menu->id,
                            'parent_id' => null,
                            'nama_varian' => $t['nama_topping'] ?? $t['nama_varian'],
                            'harga' => $t['harga'] ?? 0,
                            'tipe' => 'addon',
                        ]);
                    }
                }
            }

            // 4. Tandai status pengajuan sebagai approved
            $submission->update([
                'status' => 'approved',
                'catatan_admin' => $request->catatan_admin,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('admin.pengajuan-menu.show', $submission->id)
                ->with('success', 'Pengajuan menu berhasil disetujui! Menu resmi tenant telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyetujui menu: ' . $e->getMessage());
        }
    }

    /**
     * Tolak pengajuan menu.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $submission = MenuSubmission::findOrFail($id);

        $submission->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.pengajuan-menu.show', $submission->id)
            ->with('success', 'Pengajuan menu telah ditolak dengan catatan.');
    }
}
