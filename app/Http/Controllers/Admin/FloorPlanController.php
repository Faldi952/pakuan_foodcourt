<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloorPlan;
use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class FloorPlanController extends Controller
{
    private function getStorageFilePath(): string
    {
        return storage_path('app/floor_plan_layout.json');
    }

    private function getStoredFloorPlan(): array
    {
        $dbPlan = null;
        $dbUpdatedAt = 0;

        try {
            $plan = FloorPlan::first();
            if ($plan && !empty($plan->layout_data) && is_array($plan->layout_data)) {
                $dbPlan = [
                    'name' => $plan->name ?? 'Denah Utama Pakuan Food Court',
                    'grid_width' => (int) ($plan->grid_width ?? 24),
                    'grid_height' => (int) ($plan->grid_height ?? 16),
                    'layout_data' => $plan->layout_data,
                    'updated_at' => $plan->updated_at ? $plan->updated_at->timestamp : 0,
                ];
                $dbUpdatedAt = $dbPlan['updated_at'];
            }
        } catch (\Throwable $e) {
            // Fallback to file storage
        }

        $filePlan = null;
        $fileUpdatedAt = 0;
        $filePath = $this->getStorageFilePath();
        if (file_exists($filePath)) {
            $data = json_decode(file_get_contents($filePath), true);
            if (is_array($data) && !empty($data['layout_data'])) {
                $fileUpdatedAt = (int) ($data['updated_at'] ?? @filemtime($filePath) ?: 0);
                $filePlan = [
                    'name' => $data['name'] ?? 'Denah Utama Pakuan Food Court',
                    'grid_width' => (int) ($data['grid_width'] ?? 24),
                    'grid_height' => (int) ($data['grid_height'] ?? 16),
                    'layout_data' => $data['layout_data'],
                    'updated_at' => $fileUpdatedAt,
                ];
            }
        }

        if ($filePlan && $dbPlan) {
            return ($fileUpdatedAt >= $dbUpdatedAt) ? $filePlan : $dbPlan;
        }
        if ($filePlan) {
            return $filePlan;
        }
        if ($dbPlan) {
            return $dbPlan;
        }

        // Return default generated blueprint
        $default = [
            'name' => 'Denah Utama Pakuan Food Court',
            'grid_width' => 24,
            'grid_height' => 16,
            'layout_data' => $this->generateDefaultLayout(),
            'updated_at' => time(),
        ];
        @file_put_contents($filePath, json_encode($default, JSON_PRETTY_PRINT));
        return $default;
    }

    private function saveStoredFloorPlan(array $data): void
    {
        $data['updated_at'] = time();

        // 1. Save to JSON file as primary reliable storage
        $filePath = $this->getStorageFilePath();
        @file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));

        // 2. Try saving to DB if table exists
        try {
            $floorPlan = FloorPlan::first() ?? new FloorPlan();
            $floorPlan->name = $data['name'] ?? 'Denah Utama Pakuan Food Court';
            $floorPlan->grid_width = (int) ($data['grid_width'] ?? 24);
            $floorPlan->grid_height = (int) ($data['grid_height'] ?? 16);
            $floorPlan->layout_data = $data['layout_data'];
            $floorPlan->is_active = true;
            $floorPlan->save();
        } catch (\Throwable $e) {
            // DB not available, file storage was already written
        }
    }

    /**
     * Ambil denah beserta status real-time yang tersinkronisasi antara 3D Builder & Database Tenant
     */
    public function getSynchronizedFloorPlan(): array
    {
        $plan = $this->getStoredFloorPlan();
        $layoutData = $plan['layout_data'] ?? $this->generateDefaultLayout();
        $gridWidth = (int) ($plan['grid_width'] ?? 24);
        $gridHeight = (int) ($plan['grid_height'] ?? 16);

        try {
            $jenisTenants = JenisTenant::all()->keyBy('kode_tenant');
            $activeTenantsRaw = TenantMasuk::whereDoesntHave('tenantKeluar')->get();
            $activeTenants = collect();
            foreach ($activeTenantsRaw as $t) {
                $normKey = strtoupper(preg_replace('/\s+/', ' ', trim($t->kode_tenant)));
                $activeTenants->put($normKey, $t);
                $noSpaceKey = strtoupper(preg_replace('/\s+/', '', trim($t->kode_tenant)));
                $activeTenants->put($noSpaceKey, $t);
            }
        } catch (\Throwable $e) {
            $jenisTenants = collect([]);
            $activeTenants = collect([]);
        }

        if (is_array($layoutData)) {
            foreach ($layoutData as &$tile) {
                if (!isset($tile['type'])) {
                    continue;
                }

                $isBooth = in_array($tile['type'], ['booth', 'booth_small', 'booth_medium', 'booth_large']);
                if ($isBooth) {
                    $code = trim($tile['code'] ?? $tile['label'] ?? '');
                    $tile['code'] = $code;
                    $tile['label'] = $code;

                    // Normalize booth_type
                    $boothType = $tile['booth_type'] ?? null;
                    if ($tile['type'] === 'booth_small' || $boothType === 'small' || stripos($code, 'TK') === 0) {
                        $boothType = 'small';
                    } elseif ($tile['type'] === 'booth_medium' || $boothType === 'medium' || stripos($code, 'TS') === 0) {
                        $boothType = 'medium';
                    } elseif ($tile['type'] === 'booth_large' || $boothType === 'large' || stripos($code, 'TB') === 0) {
                        $boothType = 'large';
                    } else {
                        $boothType = $boothType ?: 'small';
                    }
                    $tile['type'] = 'booth';
                    $tile['booth_type'] = $boothType;

                    $normCode = strtoupper(preg_replace('/\s+/', ' ', $code));
                    $noSpaceCode = strtoupper(preg_replace('/\s+/', '', $code));
                    $tenant = $activeTenants->get($normCode) ?? $activeTenants->get($noSpaceCode);

                    $prefix = explode(' ', $normCode)[0] ?? substr($noSpaceCode, 0, 2);
                    $jt = $jenisTenants->get($prefix);

                    if (empty($tile['size'])) {
                        $tile['size'] = $boothType === 'large' ? '3 x 3 m' : ($boothType === 'medium' ? '2.5 x 2.5 m' : '2 x 2 m');
                    }
                    if (empty($tile['price']) && $jt) {
                        $tile['price'] = $jt->harga_sewa ?? 0;
                    }
                    $tile['area_name'] = $tile['area_name'] ?? ($jt ? $jt->jenis_tenant : ($boothType === 'large' ? 'Tenant Besar' : ($boothType === 'medium' ? 'Tenant Sedang' : 'Tenant Kecil')));

                    if ($tenant) {
                        $tile['status'] = 'Terisi';
                        $tile['is_db_occupied'] = true;
                        $tile['tenant_id'] = $tenant->id;
                        $tile['tenant_name'] = $tenant->nama_tenant;
                        $tile['tenant_photo'] = $tenant->foto_tenant_path;
                        $tile['owner_name'] = $tenant->nama_pemilik;
                        $tile['is_open'] = (bool) $tenant->getRawOriginal('is_open');
                    } else {
                        $tile['is_db_occupied'] = false;
                        // Respect manual status set in Admin 3D Builder if present, otherwise default to Kosong
                        $savedStatus = $tile['manual_status'] ?? ($tile['status'] ?? 'Kosong');
                        $tile['status'] = ($savedStatus === 'Terisi') ? 'Terisi' : 'Kosong';
                        $tile['tenant_id'] = null;
                        $tile['tenant_name'] = $tile['custom_tenant_name'] ?? null;
                        $tile['tenant_photo'] = null;
                    }
                }
            }
            unset($tile);
        }

        return [
            'name' => $plan['name'] ?? 'Denah Utama Pakuan Food Court',
            'grid_width' => $gridWidth,
            'grid_height' => $gridHeight,
            'layout_data' => $layoutData,
            'tiles' => $layoutData,
            'updated_at' => $plan['updated_at'] ?? time(),
        ];
    }

    /**
     * Tampilkan halaman 2D Grid Builder Denah di Admin
     */
    public function index()
    {
        $syncedPlan = $this->getSynchronizedFloorPlan();
        $floorPlan = (object) $syncedPlan;

        // Ambil data jenis tenant & tenant aktif untuk referensi slot
        try {
            $jenisTenants = JenisTenant::all();
            $activeTenants = TenantMasuk::whereDoesntHave('tenantKeluar')
                ->get()
                ->keyBy(function ($item) {
                    return strtoupper(preg_replace('/\s+/', ' ', trim($item->kode_tenant)));
                });
        } catch (\Throwable $e) {
            $jenisTenants = collect([]);
            $activeTenants = collect([]);
        }

        // Susun daftar semua slot resmi
        $allOfficialSlots = [];
        foreach ($jenisTenants as $jt) {
            for ($i = 1; $i <= $jt->jumlah_tenant; $i++) {
                $code = strtoupper(trim($jt->kode_tenant)) . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $isOccupied = $activeTenants->has($code);
                $tenant = $isOccupied ? $activeTenants->get($code) : null;

                $sizeType = 'small';
                $sizeName = '2 x 2 m';
                if (stripos($jt->jenis_tenant, 'sedang') !== false || $jt->kode_tenant === 'TS') {
                    $sizeType = 'medium';
                    $sizeName = '2.5 x 2.5 m';
                } elseif (stripos($jt->jenis_tenant, 'besar') !== false || $jt->kode_tenant === 'TB') {
                    $sizeType = 'large';
                    $sizeName = '3 x 3 m';
                }

                $allOfficialSlots[] = [
                    'code' => $code,
                    'area_name' => $jt->jenis_tenant,
                    'type' => $sizeType,
                    'size' => $sizeName,
                    'price' => $jt->harga_sewa ?? 0,
                    'status' => $isOccupied ? 'Terisi' : 'Kosong',
                    'tenant_name' => $tenant ? $tenant->nama_tenant : null,
                ];
            }
        }

        return view('admin.denah.index', compact('floorPlan', 'allOfficialSlots', 'jenisTenants'));
    }

    /**
     * Simpan Denah dari 2D Builder Admin
     */
    public function save(Request $request)
    {
        $request->validate([
            'grid_width' => 'required|integer|min:10|max:50',
            'grid_height' => 'required|integer|min:10|max:50',
            'layout_data' => 'required|array',
            'name' => 'nullable|string|max:255',
        ]);

        $rawTiles = $request->input('layout_data', []);
        foreach ($rawTiles as &$tile) {
            if (isset($tile['type']) && in_array($tile['type'], ['booth', 'booth_small', 'booth_medium', 'booth_large'])) {
                if (isset($tile['status'])) {
                    $tile['manual_status'] = $tile['status'];
                }
            }
        }
        unset($tile);

        $data = [
            'name' => $request->input('name', 'Denah Utama Pakuan Food Court'),
            'grid_width' => (int) $request->input('grid_width', 24),
            'grid_height' => (int) $request->input('grid_height', 16),
            'layout_data' => $rawTiles,
        ];

        $this->saveStoredFloorPlan($data);

        // Clear cache info sewa & floor plan
        Cache::forget('landing.floor_plan');
        Cache::forget('landing.info_sewa');

        $synced = $this->getSynchronizedFloorPlan();

        return response()->json([
            'success' => true,
            'message' => 'Denah Food Court berhasil disimpan dan disinkronkan ke halaman publik!',
            'floor_plan' => $synced,
        ]);
    }

    /**
     * Reset Denah ke Layout Default Pakuan Food Court
     */
    public function reset()
    {
        $defaultLayout = $this->generateDefaultLayout();

        $data = [
            'name' => 'Denah Utama Pakuan Food Court',
            'grid_width' => 24,
            'grid_height' => 16,
            'layout_data' => $defaultLayout,
        ];

        $this->saveStoredFloorPlan($data);

        Cache::forget('landing.floor_plan');
        Cache::forget('landing.info_sewa');

        $synced = $this->getSynchronizedFloorPlan();

        return response()->json([
            'success' => true,
            'message' => 'Denah berhasil di-reset ke tata letak default Pakuan Food Court!',
            'floor_plan' => $synced,
        ]);
    }

    /**
     * API JSON Layout dengan Sinkronisasi Status Terisi/Kosong Real-Time
     */
    public function getLiveLayout()
    {
        $synced = $this->getSynchronizedFloorPlan();

        return response()->json([
            'name' => $synced['name'],
            'grid_width' => $synced['grid_width'],
            'grid_height' => $synced['grid_height'],
            'tiles' => $synced['tiles'],
            'updated_at' => $synced['updated_at'],
        ]);
    }

    /**
     * Blueprint Default Tata Letak Pakuan Food Court
     */
    private function generateDefaultLayout(): array
    {
        $tiles = [];

        // 1. Entrance / Pintu Masuk di sisi depan (bawah)
        $tiles[] = ['x' => 11, 'y' => 15, 'type' => 'entrance', 'label' => 'Pintu Masuk Utama'];
        $tiles[] = ['x' => 12, 'y' => 15, 'type' => 'entrance', 'label' => 'Pintu Masuk Utama'];

        // 2. Jalur Jalan Utama (Walkways)
        // Jalan Utama Tengah (Y: 1 to 14, X: 11-12)
        for ($y = 1; $y <= 14; $y++) {
            $tiles[] = ['x' => 11, 'y' => $y, 'type' => 'road'];
            $tiles[] = ['x' => 12, 'y' => $y, 'type' => 'road'];
        }

        // Koridor Melintang Atas (Y: 2, X: 2 to 21)
        for ($x = 2; $x <= 21; $x++) {
            if ($x != 11 && $x != 12) {
                $tiles[] = ['x' => $x, 'y' => 2, 'type' => 'road'];
            }
        }

        // Koridor Melintang Bawah (Y: 13, X: 2 to 21)
        for ($x = 2; $x <= 21; $x++) {
            if ($x != 11 && $x != 12) {
                $tiles[] = ['x' => $x, 'y' => 13, 'type' => 'road'];
            }
        }

        // Koridor Sisi Kiri & Kanan (X: 2 & X: 21)
        for ($y = 3; $y <= 12; $y++) {
            $tiles[] = ['x' => 2, 'y' => $y, 'type' => 'road'];
            $tiles[] = ['x' => 21, 'y' => $y, 'type' => 'road'];
        }

        // 3. Penempatan Booth TK (Tenant Kecil, 18 Booth)
        // Sisi Kanan Luar (X: 22 & 23, Y: 1 s/d 14)
        $tkIndex = 1;
        for ($y = 1; $y <= 14 && $tkIndex <= 14; $y++) {
            $tiles[] = [
                'x' => 22,
                'y' => $y,
                'type' => 'booth',
                'booth_type' => 'small',
                'code' => 'TK ' . str_pad($tkIndex, 2, '0', STR_PAD_LEFT),
                'label' => 'TK ' . str_pad($tkIndex, 2, '0', STR_PAD_LEFT),
                'size' => '2 x 2 m',
                'price' => 2000000,
                'status' => 'Kosong',
            ];
            $tkIndex++;
        }

        // Sisa TK 15-18 di Sisi Kiri Luar Bawah & Atas
        $tiles[] = ['x' => 1, 'y' => 1, 'type' => 'booth', 'booth_type' => 'small', 'code' => 'TK 15', 'label' => 'TK 15', 'size' => '2 x 2 m', 'price' => 2000000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 1, 'y' => 3, 'type' => 'booth', 'booth_type' => 'small', 'code' => 'TK 16', 'label' => 'TK 16', 'size' => '2 x 2 m', 'price' => 2000000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 1, 'y' => 11, 'type' => 'booth', 'booth_type' => 'small', 'code' => 'TK 17', 'label' => 'TK 17', 'size' => '2 x 2 m', 'price' => 2000000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 1, 'y' => 13, 'type' => 'booth', 'booth_type' => 'small', 'code' => 'TK 18', 'label' => 'TK 18', 'size' => '2 x 2 m', 'price' => 2000000, 'status' => 'Kosong'];

        // 4. Penempatan Booth TS (Tenant Sedang, 14 Booth)
        // Deretan Atas (Y: 1, X: 4 s/d 9 dan X: 14 s/d 19)
        $tsIndex = 1;
        for ($x = 4; $x <= 9 && $tsIndex <= 6; $x++) {
            $tiles[] = [
                'x' => $x,
                'y' => 1,
                'type' => 'booth',
                'booth_type' => 'medium',
                'code' => 'TS ' . str_pad($tsIndex, 2, '0', STR_PAD_LEFT),
                'label' => 'TS ' . str_pad($tsIndex, 2, '0', STR_PAD_LEFT),
                'size' => '2.5 x 2.5 m',
                'price' => 2500000,
                'status' => 'Kosong',
            ];
            $tsIndex++;
        }
        for ($x = 14; $x <= 19 && $tsIndex <= 12; $x++) {
            $tiles[] = [
                'x' => $x,
                'y' => 1,
                'type' => 'booth',
                'booth_type' => 'medium',
                'code' => 'TS ' . str_pad($tsIndex, 2, '0', STR_PAD_LEFT),
                'label' => 'TS ' . str_pad($tsIndex, 2, '0', STR_PAD_LEFT),
                'size' => '2.5 x 2.5 m',
                'price' => 2500000,
                'status' => 'Kosong',
            ];
            $tsIndex++;
        }
        $tiles[] = ['x' => 4, 'y' => 14, 'type' => 'booth', 'booth_type' => 'medium', 'code' => 'TS 13', 'label' => 'TS 13', 'size' => '2.5 x 2.5 m', 'price' => 2500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 5, 'y' => 14, 'type' => 'booth', 'booth_type' => 'medium', 'code' => 'TS 14', 'label' => 'TS 14', 'size' => '2.5 x 2.5 m', 'price' => 2500000, 'status' => 'Kosong'];

        // 5. Penempatan Booth TB (Tenant Besar, 8 Booth)
        // Island Tengah & Sisi Strategis
        $tiles[] = ['x' => 5, 'y' => 5, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 01', 'label' => 'TB 01', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 5, 'y' => 7, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 02', 'label' => 'TB 02', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 5, 'y' => 9, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 03', 'label' => 'TB 03', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 5, 'y' => 11, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 04', 'label' => 'TB 04', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];

        $tiles[] = ['x' => 18, 'y' => 5, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 05', 'label' => 'TB 05', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 18, 'y' => 7, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 06', 'label' => 'TB 06', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 18, 'y' => 9, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 07', 'label' => 'TB 07', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];
        $tiles[] = ['x' => 18, 'y' => 11, 'type' => 'booth', 'booth_type' => 'large', 'code' => 'TB 08', 'label' => 'TB 08', 'size' => '3 x 3 m', 'price' => 3500000, 'status' => 'Kosong'];

        // 6. Area Meja Makan Bersama (Dining Tables Area)
        $diningCoords = [
            ['x' => 8, 'y' => 5], ['x' => 9, 'y' => 5], ['x' => 14, 'y' => 5], ['x' => 15, 'y' => 5],
            ['x' => 8, 'y' => 7], ['x' => 9, 'y' => 7], ['x' => 14, 'y' => 7], ['x' => 15, 'y' => 7],
            ['x' => 8, 'y' => 9], ['x' => 9, 'y' => 9], ['x' => 14, 'y' => 9], ['x' => 15, 'y' => 9],
            ['x' => 8, 'y' => 11], ['x' => 9, 'y' => 11], ['x' => 14, 'y' => 11], ['x' => 15, 'y' => 11],
        ];
        foreach ($diningCoords as $dc) {
            $tiles[] = ['x' => $dc['x'], 'y' => $dc['y'], 'type' => 'dining_table', 'label' => 'Meja Pengunjung'];
        }

        // 7. Fasilitas Pendukung (Panggung, Toilet, Kasir/Info)
        $tiles[] = ['x' => 11, 'y' => 0, 'type' => 'stage', 'label' => 'Panggung / Live Acoustic'];
        $tiles[] = ['x' => 12, 'y' => 0, 'type' => 'stage', 'label' => 'Panggung / Live Acoustic'];
        $tiles[] = ['x' => 0, 'y' => 6, 'type' => 'toilet', 'label' => 'Toilet Pria & Wanita'];
        $tiles[] = ['x' => 0, 'y' => 7, 'type' => 'toilet', 'label' => 'Toilet'];
        $tiles[] = ['x' => 0, 'y' => 8, 'type' => 'wastafel', 'label' => 'Wastafel & Cuci Tangan'];
        $tiles[] = ['x' => 9, 'y' => 14, 'type' => 'cashier', 'label' => 'Pos Informasi / Kasir'];

        return $tiles;
    }
}
