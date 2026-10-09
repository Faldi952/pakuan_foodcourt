<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\JenisTenant;
use App\Models\Proposal;
use App\Models\MenuTenant;
use App\Models\MenuRekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

use App\Models\MitraBrand;

class LandingPageController extends Controller
{
    // 1. Halaman HOME (Landing)
    public function index()
    {
        // Cache 5 menit — data home jarang berubah
        $featuredTenants = Cache::remember('landing.featured_tenants', 300, function () {
            return TenantMasuk::whereDoesntHave('tenantKeluar')
                ->with('menus')
                ->orderBy('priority', 'desc')
                ->latest()
                ->take(6)
                ->get();
        });

        // Ambil mitra brands yang aktif
        $mitras = Cache::remember('landing.mitra_brands', 600, function () {
            return MitraBrand::where('status_aktif', true)
                ->orderBy('urutan')
                ->get();
        });

        // Ambil jenis tenant untuk dropdown proposal
        $jenisTenants = Cache::remember('landing.jenis_tenants', 600, function () {
            try {
                return JenisTenant::all();
            } catch (\Exception $e) {
                return collect([]);
            }
        });

        // Ambil galeri foto yang aktif
        $galleries = Cache::remember('landing.galleries', 300, function () {
            try {
                return \App\Models\Gallery::where('is_active', true)->latest()->get();
            } catch (\Exception $e) {
                return collect([]);
            }
        });

        return view('landing.home', compact('featuredTenants', 'mitras', 'jenisTenants', 'galleries'));
    }

    // 2. Halaman Daftar Semua Tenant (cache 10 menit)
    public function daftarTenant()
    {
        $tenants = Cache::remember('landing.daftar_tenant', 600, function () {
            return TenantMasuk::whereDoesntHave('tenantKeluar')
                ->with('menus')
                ->orderBy('priority', 'desc')
                ->latest()
                ->get();
        });

        return view('landing.tenants', compact('tenants'));
    }

    // 3. Halaman Detail Tenant & Menu (cache per-tenant, 5 menit)
    public function show($id)
    {
        $tenant = Cache::remember("landing.tenant.{$id}", 300, function () use ($id) {
            return TenantMasuk::whereDoesntHave('tenantKeluar')
                ->with('menus.variants')
                ->findOrFail($id);
        });

        return view('landing.show', compact('tenant'));
    }

    // 4. Halaman Info Sewa (Cek Slot) — FIX N+1 QUERY
    public function infoSewa()
    {
        $occupancyData = Cache::remember('landing.info_sewa', 120, function () {
            // ✅ SATU query untuk semua jenis tenant
            $jenisTenants = JenisTenant::all();

            // ✅ SATU query untuk semua tenant aktif, index by kode_tenant
            $allActiveTenants = TenantMasuk::whereDoesntHave('tenantKeluar')
                ->get()
                ->keyBy('kode_tenant');

            $result = [];
            foreach ($jenisTenants as $jenis) {
                $slots = [];

                for ($i = 1; $i <= $jenis->jumlah_tenant; $i++) {
                    $kodeSlot = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);

                    // Lookup dari memory, bukan dari database
                    $activeTenant = $allActiveTenants->get($kodeSlot);

                    $status = 'Kosong';
                    $data   = null;

                    if ($activeTenant) {
                        $status = 'Terisi';
                        $data   = [
                            'id'          => $activeTenant->id,
                            'nama_tenant' => $activeTenant->nama_tenant,
                            'foto'        => $activeTenant->foto_tenant_path,
                            'pemilik'     => $activeTenant->nama_pemilik,
                            'is_open'     => (bool) $activeTenant->getRawOriginal('is_open'), // raw value, tanpa mutator jam 18
                        ];
                    }

                    $slots[] = [
                        'kode_slot' => $kodeSlot,
                        'status'    => $status,
                        'tenant'    => $data,
                    ];
                }

                $result[] = [
                    'nama_area' => $jenis->jenis_tenant,
                    'harga'     => $jenis->harga_sewa,
                    'slots'     => $slots,
                ];
            }

            return $result;
        });


        // Fetch Menu names for reference (Active and Recommended) - SEPARATED
        $activeMenus = Cache::remember('landing.active_menus_list', 300, function () {
            try {
                return MenuTenant::whereHas('tenant', function($q) {
                    $q->whereDoesntHave('tenantKeluar');
                })->pluck('nama_menu')->unique()->sort()->values();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        $recommendedMenus = Cache::remember('landing.recommended_menus_list', 300, function () {
            try {
                return MenuRekomendasi::pluck('nama_menu')->unique()->sort()->values();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Fetch Floor Plan Layout from Admin Map Builder
        $floorPlanData = Cache::remember('landing.floor_plan', 120, function () {
            $layout = null;
            $width = 24;
            $height = 16;

            try {
                $plan = \App\Models\FloorPlan::first();
                if ($plan && !empty($plan->layout_data)) {
                    $layout = $plan->layout_data;
                    $width = $plan->grid_width ?? 24;
                    $height = $plan->grid_height ?? 16;
                }
            } catch (\Throwable $e) {
                // Ignore DB error
            }

            if (!$layout) {
                $filePath = storage_path('app/floor_plan_layout.json');
                if (file_exists($filePath)) {
                    $json = json_decode(file_get_contents($filePath), true);
                    if (is_array($json) && !empty($json['layout_data'])) {
                        $layout = $json['layout_data'];
                        $width = $json['grid_width'] ?? 24;
                        $height = $json['grid_height'] ?? 16;
                    }
                }
            }

            return [
                'grid_width' => $width,
                'grid_height' => $height,
                'tiles' => $layout,
            ];
        });

        // Sync tenant realtime state to floor plan tiles
        if (!empty($floorPlanData['tiles']) && is_array($floorPlanData['tiles'])) {
            $allActiveTenants = TenantMasuk::whereDoesntHave('tenantKeluar')
                ->get()
                ->keyBy('kode_tenant');

            foreach ($floorPlanData['tiles'] as &$tile) {
                if (isset($tile['type']) && in_array($tile['type'], ['booth', 'booth_small', 'booth_medium', 'booth_large']) && !empty($tile['code'])) {
                    $code = trim($tile['code']);
                    $isOccupied = $allActiveTenants->has($code);
                    $tenant = $isOccupied ? $allActiveTenants->get($code) : null;

                    $tile['status'] = $isOccupied ? 'Terisi' : 'Kosong';
                    if ($tenant) {
                        $tile['tenant_name'] = $tenant->nama_tenant;
                        $tile['tenant_photo'] = $tenant->foto_tenant_path;
                        $tile['owner_name'] = $tenant->nama_pemilik;
                        $tile['is_open'] = (bool) $tenant->getRawOriginal('is_open');
                    } else {
                        $tile['tenant_name'] = null;
                        $tile['tenant_photo'] = null;
                    }
                }
            }
        }

        return view('landing.sewa', compact('occupancyData', 'activeMenus', 'recommendedMenus', 'floorPlanData'));
    }

    // 5. Halaman Proposal (cache 2 menit, bust saat ada filter)
    public function infoProposal(Request $request)
    {
        // Get dropdown lists
        $jenisUsahaList = Cache::remember('landing.jenis_usaha_list', 600, function () {
            return Proposal::whereNotNull('jenis_usaha')
                ->distinct()
                ->pluck('jenis_usaha');
        });

        $lokasiList = Cache::remember('landing.lokasi_list', 600, function () {
            return Proposal::whereNotNull('lokasi_diinginkan')
                ->distinct()
                ->pluck('lokasi_diinginkan');
        });

        // Filters
        $filterJenis = $request->get('jenis', 'all');
        $filterLokasi = $request->get('lokasi', 'all');
        $search = $request->get('search', '');

        // Helper untuk membuat query dasar ter-filter
        $baseQuery = function() use ($filterJenis, $filterLokasi, $search) {
            $query = Proposal::query();

            // Filter Search
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul_proposal', 'like', "%{$search}%")
                      ->orWhere('nama_pengaju', 'like', "%{$search}%");
                });
            }

            if ($filterJenis && $filterJenis !== 'all') {
                $query->where('jenis_usaha', $filterJenis);
            }

            if ($filterLokasi && $filterLokasi !== 'all') {
                $query->where('lokasi_diinginkan', $filterLokasi);
            }

            return $query->orderBy('created_at', 'asc');
        };

        // 1. Query & Get: Disetujui
        $disetujui = $baseQuery()
            ->whereIn('status', ['disetujui', 'approved'])
            ->get();

        // 2. Query & Get: Ditolak
        $ditolak = $baseQuery()
            ->where(function($q) {
                $q->whereIn('status', ['ditolak', 'rejected'])
                  ->orWhere('status_spv', 'rejected')
                  ->orWhere('status_mo', 'rejected')
                  ->orWhere('status_gm', 'rejected');
            })
            ->get();

        // 3. Query & Get: Dalam Seleksi
        $dalamSeleksi = $baseQuery()
            ->whereNotIn('status', ['disetujui', 'approved', 'ditolak', 'rejected'])
            ->where(function($q) {
                $q->where('status_spv', '!=', 'rejected')
                  ->where('status_mo', '!=', 'rejected')
                  ->where('status_gm', '!=', 'rejected')
                  ->orWhereNull('status_spv');
            })
            ->where(function($q) {
                $q->where('di_seleksi', true)
                  ->orWhere('status', 'diproses');
            })
            ->get();

        // 4. Query & Get: Belum Diproses
        $belumDiproses = $baseQuery()
            ->whereNotIn('status', ['disetujui', 'approved', 'ditolak', 'rejected'])
            ->where(function($q) {
                $q->where('status_spv', '!=', 'rejected')
                  ->where('status_mo', '!=', 'rejected')
                  ->where('status_gm', '!=', 'rejected')
                  ->orWhereNull('status_spv');
            })
            ->where('di_seleksi', false)
            ->where('status', '!=', 'diproses')
            ->get();

        return view('landing.proposal', compact('jenisUsahaList', 'lokasiList', 'disetujui', 'ditolak', 'dalamSeleksi', 'belumDiproses'));
    }

    public function saran()
    {
        return view('landing.saran');
    }

    public function infoEvent()
    {
        $events = \App\Models\JadwalEvent::orderBy('tanggal_event', 'asc')->get();
        return view('landing.event', compact('events'));
    }

    public function downloadActiveMenu()
    {
        $menus = MenuTenant::whereHas('tenant', function($q) {
                $q->whereDoesntHave('tenantKeluar');
            })
            ->with('tenant')
            ->get()
            ->groupBy('tenant.nama_tenant');

        $date = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i');
        $title = 'Katalog Menu Aktif - Pakuan Food Court';

        $pdf = Pdf::loadView('pdf.menu-aktif', compact('menus', 'date', 'title'));
        return $pdf->download('Katalog_Menu_Aktif_Pakuan.pdf');
    }

    public function downloadRecommendedMenu()
    {
        $menus = MenuRekomendasi::all();
        $date = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i');
        $title = 'Katalog Menu Rekomendasi - Pakuan Food Court';

        $pdf = Pdf::loadView('pdf.menu-rekomendasi', compact('menus', 'date', 'title'));
        return $pdf->download('Katalog_Menu_Rekomendasi_Pakuan.pdf');
    }

    public function showProposalForm()
    {
        $jenisTenants = JenisTenant::all();
        return view('landing.formulir_proposal', compact('jenisTenants'));
    }

    public function storeProposal(Request $request)
    {
        $request->validate([
            'nama_pengaju' => 'required|string|max:255',
            'email_pengaju' => 'required|email|max:255',
            'no_telepon' => 'required|string|max:15',
            'jenis_usaha' => 'required|string|max:255',
            'judul_proposal' => 'required|string|max:255',
            'deskripsi_usaha' => 'required|string',
            'lokasi_diinginkan' => 'required|string|max:255',
            'modal_usaha' => 'nullable|numeric|min:0',
            'menu_names' => 'required|array|min:1',
            'menu_names.*' => 'required|string|max:255',
            'menu_photos' => 'nullable|array',
            'menu_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $menuNames = $request->input('menu_names', []);
        $menuPhotos = $request->file('menu_photos', []);
        $photoPaths = [];

        // Resolve storage directories (supports both standard Laravel storage and Hostinger split public_html setup)
        $hostingerPublicHtml = base_path('../public_html');
        $isHostinger = is_dir($hostingerPublicHtml);
        
        $directoriesToSave = [
            storage_path('app/public'),
        ];
        if ($isHostinger) {
            $directoriesToSave[] = $hostingerPublicHtml . '/storage';
        }
        $directoriesToSave[] = public_path('storage');
        $directoriesToSave = array_unique($directoriesToSave);

        foreach ($menuNames as $index => $name) {
            $fotoMenuPath = null;
            if (isset($menuPhotos[$index]) && $menuPhotos[$index]->isValid()) {
                $file = $menuPhotos[$index];
                $extension = strtolower($file->getClientOriginalExtension());
                $tempPath = $file->getRealPath();

                // Native GD compression to JPEG with 60% quality
                switch ($extension) {
                    case 'jpeg':
                    case 'jpg':
                        $image = @imagecreatefromjpeg($tempPath);
                        break;
                    case 'png':
                        $image = @imagecreatefrompng($tempPath);
                        break;
                    case 'webp':
                        $image = @imagecreatefromwebp($tempPath);
                        break;
                    default:
                        $image = false;
                }

                $filename = 'menu_' . uniqid() . ($image ? '.jpg' : '.' . $extension);
                $fotoMenuPath = 'proposal-photos/' . $filename;

                foreach ($directoriesToSave as $baseDir) {
                    $targetDir = $baseDir . '/proposal-photos';
                    if (!file_exists($targetDir)) {
                        @mkdir($targetDir, 0755, true);
                        @chmod($targetDir, 0755);
                    }
                    $destination = $targetDir . '/' . $filename;

                    if ($image) {
                        $maxWidth = 1200;
                        $maxHeight = 1200;
                        $origWidth = imagesx($image);
                        $origHeight = imagesy($image);

                        $newWidth = $origWidth;
                        $newHeight = $origHeight;

                        if ($origWidth > $maxWidth || $origHeight > $maxHeight) {
                            $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
                            $newWidth = (int) round($origWidth * $ratio);
                            $newHeight = (int) round($origHeight * $ratio);
                        }

                        $bg = imagecreatetruecolor($newWidth, $newHeight);
                        $white = imagecolorallocate($bg, 255, 255, 255);
                        imagefill($bg, 0, 0, $white);

                        imagecopyresampled($bg, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
                        imagejpeg($bg, $destination, 75);
                        imagedestroy($bg);
                    } else {
                        @copy($tempPath, $destination);
                    }

                    // Crucial: Set 0644 read permissions so LiteSpeed web server can serve the file (fixes 403 Forbidden)
                    @chmod($destination, 0644);
                }

                if ($image) {
                    imagedestroy($image);
                }
            }
            $photoPaths[] = $fotoMenuPath;
        }

        $fileProposalPath = null;
        if ($request->hasFile('file_proposal')) {
            $file = $request->file('file_proposal');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = 'doc_' . uniqid() . '.' . $extension;
            $fileProposalPath = 'proposal-files/' . $filename;

            foreach ($directoriesToSave as $baseDir) {
                $targetDir = $baseDir . '/proposal-files';
                if (!file_exists($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                    @chmod($targetDir, 0755);
                }
                $destination = $targetDir . '/' . $filename;
                @copy($file->getRealPath(), $destination);
                @chmod($destination, 0644);
            }
        }

        Proposal::create([
            'judul_proposal' => $request->judul_proposal,
            'nama_pengaju' => $request->nama_pengaju,
            'email_pengaju' => $request->email_pengaju,
            'no_telepon' => $request->no_telepon,
            'deskripsi_usaha' => $request->deskripsi_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'modal_usaha' => $request->modal_usaha ?? 0,
            'lokasi_diinginkan' => $request->lokasi_diinginkan,
            'tanggal_pengajuan' => now(),
            'status' => 'diajukan',
            'is_landing' => true,
            'nama_menu' => json_encode($menuNames),
            'foto_menu_path' => json_encode($photoPaths),
            'file_proposal_path' => $fileProposalPath,
        ]);

        return redirect()->route('info.proposal')->with('success', 'Proposal Anda berhasil disimpan dan dikirim ke Admin Pakuan Food Court. Mohon tunggu informasi selanjutnya dari Pakuan Food Court.');
    }
}
