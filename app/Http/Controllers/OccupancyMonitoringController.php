<?php

namespace App\Http\Controllers;

use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OccupancyMonitoringController extends Controller
{
    // File: app/Http/Controllers/OccupancyMonitoringController.php

    public function index(Request $request)
    {
        // --- BAGIAN 1: LOGIKA SLOT OCCUPANCY ---

        $jenisTenants = JenisTenant::all();
        $occupancyData = [];

        foreach ($jenisTenants as $jenis) {
            $slots = [];
            for ($i = 1; $i <= $jenis->jumlah_tenant; $i++) {
                $kodeSlot = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);

                // Ambil tenant di slot ini YANG BELUM ADA di tabel tenant_keluar
                $activeTenant = TenantMasuk::with(['menus', 'barangs'])
                                ->where('kode_tenant', $kodeSlot)
                                ->whereDoesntHave('tenantKeluar')
                                ->first();

                // Default status (anggap kosong dulu)
                $status = 'Kosong';
                $penyewa = '-';
                $foto = null;
                $dataTenant = null;

                // Jika $activeTenant ditemukan, berarti slot ini TERISI
                if ($activeTenant) {
                    $status = 'Terisi';
                    $penyewa = $activeTenant->nama_tenant;
                    $foto = $activeTenant->foto_tenant_path;
                    // $activeTenant otomatis sudah membawa kolom 'is_open' jika ada di database
                    $dataTenant = $activeTenant;
                }

                $slots[] = [
                    'kode_slot' => $kodeSlot,
                    'status' => $status,
                    'penyewa' => $penyewa,
                    'foto' => $foto,
                    'data' => $dataTenant
                ];
            }

            $occupancyData[] = [
                'jenis' => $jenis->jenis_tenant,
                'slots' => $slots
            ];
        }

        // --- BAGIAN 2: LOGIKA RIWAYAT ---
        $queryHistory = TenantKeluar::with('tenantMasuk');
        if ($request->filled('search')) {
            $search = $request->search;
            $queryHistory->whereHas('tenantMasuk', function($q) use ($search) {
                $q->where('nama_tenant', 'like', "%{$search}%")
                ->orWhere('kode_tenant', 'like', "%{$search}%");
            });
        }
        $historyKeluar = $queryHistory->orderBy('tanggal_keluar', 'desc')->paginate(10);

        return view('admin.occupancy-monitoring.index', compact('occupancyData', 'historyKeluar'));
    }

    /**
     * Method untuk Mengubah Status Buka/Tutup (AJAX)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            // Validasi input — terima boolean, 0, 1, "0", "1", "true", "false"
            $request->validate([
                'is_open' => 'required',
            ]);

            // Paksa konversi ke boolean (handle semua format dari JS)
            $isOpen = filter_var($request->input('is_open'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            if ($isOpen === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nilai is_open tidak valid. Harus berupa true atau false.',
                ], 422);
            }

            // Cari tenant berdasarkan ID
            $tenant = TenantMasuk::find($id);

            if (!$tenant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tenant tidak ditemukan.',
                ], 404);
            }

            // Update langsung via query builder
            \Illuminate\Support\Facades\DB::table('tenant_masuks')
                ->where('id', $tenant->id)
                ->update(['is_open' => $isOpen ? 1 : 0]);

            // Hapus semua cache landing page agar website publik langsung update
            Cache::forget('landing.featured_tenants');
            Cache::forget('landing.daftar_tenant');
            Cache::forget('landing.daftar_tenant.v2');
            Cache::forget('landing.info_sewa');
            Cache::forget("landing.tenant.{$tenant->id}");
            Cache::forget("landing.tenant.v2.{$tenant->id}");

            return response()->json([
                'success'  => true,
                'message'  => 'Status berhasil diperbarui',
                'is_open'  => (bool) $isOpen,
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            // Jika kolom is_open belum ada di database (migration belum dijalankan)
            \Illuminate\Support\Facades\Log::error('toggleStatus DB Error: ' . $e->getMessage());

            $isColumnMissing = str_contains($e->getMessage(), "Unknown column 'is_open'")
                             || str_contains($e->getMessage(), 'is_open');

            return response()->json([
                'success' => false,
                'message' => $isColumnMissing
                    ? 'Kolom is_open belum ada di database. Jalankan: php artisan migrate'
                    : 'Database error: ' . $e->getMessage(),
            ], 500);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('toggleStatus Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function updatePriority(Request $request, $id)
    {
        try {
            $request->validate([
                'priority' => 'required|integer|min:0',
            ]);

            $tenant = TenantMasuk::findOrFail($id);
            $tenant->update(['priority' => $request->priority]);

            // Clear cache
            Cache::forget('landing.featured_tenants');
            Cache::forget('landing.daftar_tenant');
            Cache::forget('landing.daftar_tenant.v2');
            Cache::forget("landing.tenant.{$tenant->id}");
            Cache::forget("landing.tenant.v2.{$tenant->id}");

            return response()->json([
                'success' => true,
                'message' => 'Prioritas berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui prioritas: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function toggleWa(Request $request, $id)
    {
        try {
            $request->validate([
                'is_wa_active' => 'required',
            ]);

            $isWaActive = filter_var($request->input('is_wa_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            if ($isWaActive === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nilai is_wa_active tidak valid. Harus berupa true atau false.',
                ], 422);
            }

            $tenant = TenantMasuk::find($id);

            if (!$tenant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tenant tidak ditemukan.',
                ], 404);
            }

            \Illuminate\Support\Facades\DB::table('tenant_masuks')
                ->where('id', $tenant->id)
                ->update(['is_wa_active' => $isWaActive ? 1 : 0]);

            // Hapus semua cache landing page agar website publik langsung update
            Cache::forget('landing.featured_tenants');
            Cache::forget('landing.daftar_tenant');
            Cache::forget('landing.daftar_tenant.v2');
            Cache::forget('landing.info_sewa');
            Cache::forget("landing.tenant.{$tenant->id}");
            Cache::forget("landing.tenant.v2.{$tenant->id}");

            return response()->json([
                'success'      => true,
                'message'      => 'Status WhatsApp berhasil diperbarui',
                'is_wa_active' => (bool) $isWaActive,
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            \Illuminate\Support\Facades\Log::error('toggleWa DB Error: ' . $e->getMessage());

            $isColumnMissing = str_contains($e->getMessage(), "Unknown column 'is_wa_active'")
                             || str_contains($e->getMessage(), 'is_wa_active');

            return response()->json([
                'success' => false,
                'message' => $isColumnMissing
                    ? 'Kolom is_wa_active belum ada di database. Jalankan: php artisan migrate'
                    : 'Database error: ' . $e->getMessage(),
            ], 500);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('toggleWa Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
            ], 500);
        }
    }
}
