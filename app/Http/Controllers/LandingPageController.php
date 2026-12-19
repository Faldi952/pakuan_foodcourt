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
use App\Support\PublicFormGuard;

class LandingPageController extends Controller
{
    // 1. Halaman HOME (Landing — Interactive 3D Food Court)
    public function index()
    {
        // Cache 5 menit — data home jarang berubah
        $featuredTenants = Cache::remember('landing.featured_tenants', 300, function () {
            try {
                return TenantMasuk::whereDoesntHave('tenantKeluar')
                    ->with('menus')
                    ->orderBy('priority', 'desc')
                    ->latest()
                    ->take(6)
                    ->get();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Ambil mitra brands yang aktif
        $mitras = Cache::remember('landing.mitra_brands', 600, function () {
            try {
                return MitraBrand::where('status_aktif', true)
                    ->orderBy('urutan')
                    ->get();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Ambil jenis tenant untuk dropdown proposal
        $jenisTenants = Cache::remember('landing.jenis_tenants', 600, function () {
            try {
                return JenisTenant::all();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Ambil galeri foto yang aktif
        $galleries = Cache::remember('landing.galleries', 300, function () {
            try {
                return \App\Models\Gallery::where('is_active', true)->latest()->get();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Data Denah 3D tersinkronisasi untuk Interactive Diorama Hero
        try {
            $floorPlanData = app(\App\Http\Controllers\Admin\FloorPlanController::class)->getSynchronizedFloorPlan();
        } catch (\Throwable $e) {
            $floorPlanData = [
                'name' => 'Denah Utama Pakuan Food Court',
                'grid_width' => 24,
                'grid_height' => 16,
                'tiles' => [],
            ];
        }

        // Detail tenant & menu per kode booth untuk panel inspektor 3D
        $boothDetails = [];
        $activeTenantCount = 0;
        $openTenantCount = 0;
        $totalMenuCount = 0;
        $minMenuPrice = null;

        try {
            $allActiveTenants = Cache::remember('landing.home_all_active_tenants', 300, function () {
                return TenantMasuk::whereDoesntHave('tenantKeluar')
                    ->with(['menus' => function ($q) {
                        $q->select(['id', 'tenant_masuk_id', 'nama_menu', 'harga_menu', 'jenis_menu', 'kategori_menu', 'foto_menu_path']);
                    }])
                    ->orderBy('priority', 'desc')
                    ->get();
            });

            $activeTenantCount = $allActiveTenants->count();

            foreach ($allActiveTenants as $t) {
                $normCode = strtoupper(preg_replace('/\s+/', ' ', trim($t->kode_tenant ?? '')));
                $isOpen = (bool) $t->is_open;
                if ($isOpen) {
                    $openTenantCount++;
                }

                $menusList = [];
                foreach ($t->menus as $m) {
                    $totalMenuCount++;
                    $harga = is_numeric($m->harga_menu) ? (int) $m->harga_menu : null;
                    if ($harga && $harga > 0 && ($minMenuPrice === null || $harga < $minMenuPrice)) {
                        $minMenuPrice = $harga;
                    }
                    if (count($menusList) < 4) {
                        $menusList[] = [
                            'nama' => $m->nama_menu,
                            'harga' => $harga,
                            'kategori' => $m->kategori_menu ?? $m->jenis_menu ?? '',
                            'foto' => !empty($m->foto_menu_path) ? asset('storage/' . $m->foto_menu_path) : null,
                        ];
                    }
                }

                $waClean = preg_replace('/[^0-9]/', '', (string) ($t->no_whatsapp ?? ''));
                if (str_starts_with($waClean, '0')) {
                    $waClean = '62' . substr($waClean, 1);
                }

                if ($normCode !== '') {
                    $boothDetails[$normCode] = [
                        'id' => $t->id,
                        'code' => $normCode,
                        'nama_tenant' => $t->nama_tenant,
                        'pemilik' => $t->nama_pemilik,
                        'foto' => !empty($t->foto_tenant_path) ? asset('storage/' . $t->foto_tenant_path) : null,
                        'foto_raw' => $t->foto_tenant_path,
                        'is_open' => $isOpen,
                        'is_wa_active' => (bool) $t->is_wa_active,
                        'wa_url' => ($t->is_wa_active && $waClean !== '') ? ('https://wa.me/' . $waClean) : null,
                        'detail_url' => route('tenant.show', $t->id),
                        'menu_count' => $t->menus->count(),
                        'menus' => $menusList,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Biarkan fallback kosong jika tabel belum siap
        }

        // Bangun $mapSlotsData & $totalAvailable agar Denah 3D di Home 100% identik dengan halaman Info Sewa
        $builderBoothMap = [];
        if (!empty($floorPlanData['tiles']) && is_array($floorPlanData['tiles'])) {
            foreach ($floorPlanData['tiles'] as $tile) {
                if (isset($tile['type']) && in_array($tile['type'], ['booth', 'booth_small', 'booth_medium', 'booth_large']) && !empty($tile['code'])) {
                    $normCode = strtoupper(preg_replace('/\s+/', ' ', trim($tile['code'])));
                    $builderBoothMap[$normCode] = $tile;
                }
            }
        }

        $mapSlotsData = [];
        $totalAvailable = 0;

        foreach ($jenisTenants as $jenis) {
            for ($i = 1; $i <= (int) ($jenis->jumlah_tenant ?? 0); $i++) {
                $kodeSlot = strtoupper(trim($jenis->kode_tenant)) . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $activeInfo = $boothDetails[$kodeSlot] ?? null;
                $builderTile = $builderBoothMap[$kodeSlot] ?? null;

                $status = 'Kosong';
                $tenantPayload = null;

                if ($activeInfo) {
                    $status = 'Terisi';
                    $tenantPayload = [
                        'id' => $activeInfo['id'],
                        'nama_tenant' => $activeInfo['nama_tenant'],
                        'foto_tenant' => $activeInfo['foto_raw'] ?? null,
                        'nama_pemilik' => $activeInfo['pemilik'] ?? null,
                        'is_buka' => (bool) ($activeInfo['is_open'] ?? true),
                    ];
                } elseif ($builderTile && ($builderTile['status'] ?? 'Kosong') === 'Terisi') {
                    $status = 'Terisi';
                }

                if ($status === 'Kosong') {
                    $totalAvailable++;
                }

                $prefix = strtoupper(trim($jenis->kode_tenant));
                $slotType = $prefix === 'TK' ? 'kecil' : ($prefix === 'TB' ? 'besar' : 'sedang');
                $defaultSize = $prefix === 'TK' ? '2 x 2 m' : ($prefix === 'TB' ? '3 x 3 m' : '2.5 x 2.5 m');

                $mapSlotsData[$kodeSlot] = [
                    'kode' => $kodeSlot,
                    'status' => $status,
                    'nama_area' => $jenis->jenis_tenant,
                    'harga' => ($builderTile && !empty($builderTile['price'])) ? $builderTile['price'] : ($jenis->harga_sewa ?? 0),
                    'tenant' => $tenantPayload,
                    'desc' => ($builderTile && !empty($builderTile['desc'])) ? $builderTile['desc'] : null,
                    'type' => $slotType,
                    'size' => ($builderTile && !empty($builderTile['size'])) ? $builderTile['size'] : $defaultSize,
                ];
            }
        }

        // Fallback hitung slot kosong dari floorPlanData jika tabel jenis_tenants kosong
        if (empty($mapSlotsData) && !empty($floorPlanData['tiles']) && is_array($floorPlanData['tiles'])) {
            foreach ($floorPlanData['tiles'] as $tile) {
                if (($tile['type'] ?? '') === 'booth' && ($tile['status'] ?? 'Kosong') === 'Kosong') {
                    $totalAvailable++;
                }
            }
        }

        // Ambil jadwal kegiatan/event terbaru jika tersedia di database
        $upcomingEvents = Cache::remember('landing.home_upcoming_events', 300, function () {
            try {
                return \App\Models\JadwalEvent::whereDate('tanggal_event', '>=', Carbon::now('Asia/Jakarta')->toDateString())
                    ->orderBy('tanggal_event', 'asc')
                    ->take(6)
                    ->get();
            } catch (\Throwable $e) {
                return collect([]);
            }
        });

        // Status operasional real-time (Senin–Sabtu, 07.00–18.00 WIB)
        $nowJakarta = Carbon::now('Asia/Jakarta');
        $isFoodCourtOpen = !$nowJakarta->isSunday() && $nowJakarta->hour >= 7 && $nowJakarta->hour < 18;

        $homeStats = [
            'active_tenants' => $activeTenantCount,
            'open_tenants' => $openTenantCount,
            'available_slots' => $totalAvailable,
            'total_menus' => $totalMenuCount,
            'min_price' => $minMenuPrice,
            'is_open_now' => $isFoodCourtOpen,
        ];

        $proposalGuard = PublicFormGuard::issueChallenge('proposal');

        return view('landing.home', compact(
            'featuredTenants',
            'mitras',
            'jenisTenants',
            'galleries',
            'floorPlanData',
            'boothDetails',
            'mapSlotsData',
            'totalAvailable',
            'homeStats',
            'upcomingEvents',
            'proposalGuard'
        ));
    }

    // 2. Halaman Daftar Semua Tenant (cache 10 menit - select kolom ringan saja)
    public function daftarTenant()
    {
        $tenants = Cache::remember('landing.daftar_tenant.v2', 600, function () {
            return TenantMasuk::select([
                    'id', 'nama_tenant', 'kode_tenant', 'nama_pemilik',
                    'no_whatsapp', 'foto_tenant_path', 'is_open', 'is_wa_active', 'priority', 'created_at'
                ])
                ->whereDoesntHave('tenantKeluar')
                ->with(['menus:id,tenant_masuk_id,nama_menu,jenis_menu,kategori_menu'])
                ->orderBy('priority', 'desc')
                ->latest()
                ->get();
        });

        return view('landing.tenants', compact('tenants'));
    }

    // 3. Halaman Detail Tenant & Menu (cache per-tenant, 5 menit)
    public function show($id)
    {
        $tenant = Cache::remember("landing.tenant.v2.{$id}", 300, function () use ($id) {
            return TenantMasuk::select([
                    'id', 'nama_tenant', 'kode_tenant', 'nama_pemilik',
                    'no_whatsapp', 'foto_tenant_path', 'is_open', 'is_wa_active', 'priority'
                ])
                ->whereDoesntHave('tenantKeluar')
                ->with([
                    'menus:id,tenant_masuk_id,nama_menu,harga_menu,jenis_menu,kategori_menu,foto_menu_path',
                    'menus.variants:id,menu_tenant_id,parent_id,nama_varian,harga,tipe'
                ])
                ->findOrFail($id);
        });

        return view('landing.show', compact('tenant'));
    }

    // 4. Halaman Info Sewa (Cek Slot) — FIX N+1 QUERY & SINKRONISASI 3D BUILDER
    public function infoSewa()
    {
        // Ambil Denah 3D yang sudah tersinkronisasi dari FloorPlanController
        $floorPlanData = app(\App\Http\Controllers\Admin\FloorPlanController::class)->getSynchronizedFloorPlan();

        // Map booth tiles dari 3D Builder berdasarkan kode slot
        $builderBoothMap = [];
        if (!empty($floorPlanData['tiles']) && is_array($floorPlanData['tiles'])) {
            foreach ($floorPlanData['tiles'] as $t) {
                if (isset($t['type']) && in_array($t['type'], ['booth', 'booth_small', 'booth_medium', 'booth_large']) && !empty($t['code'])) {
                    $normCode = strtoupper(preg_replace('/\s+/', ' ', trim($t['code'])));
                    $builderBoothMap[$normCode] = $t;
                }
            }
        }

        // ✅ SATU query untuk semua jenis tenant & semua tenant aktif
        $jenisTenants = JenisTenant::all();
        $allActiveTenantsRaw = TenantMasuk::whereDoesntHave('tenantKeluar')->get();
        $allActiveTenants = collect();
        foreach ($allActiveTenantsRaw as $t) {
            $normKey = strtoupper(preg_replace('/\s+/', ' ', trim($t->kode_tenant)));
            $allActiveTenants->put($normKey, $t);
        }

        $occupancyData = [];
        foreach ($jenisTenants as $jenis) {
            $slots = [];

            for ($i = 1; $i <= $jenis->jumlah_tenant; $i++) {
                $kodeSlot = strtoupper(trim($jenis->kode_tenant)) . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $activeTenant = $allActiveTenants->get($kodeSlot);
                $builderTile = $builderBoothMap[$kodeSlot] ?? null;

                $status = 'Kosong';
                $data   = null;

                if ($activeTenant) {
                    $status = 'Terisi';
                    $data   = [
                        'id'          => $activeTenant->id,
                        'nama_tenant' => $activeTenant->nama_tenant,
                        'foto'        => $activeTenant->foto_tenant_path,
                        'pemilik'     => $activeTenant->nama_pemilik,
                        'is_open'     => (bool) $activeTenant->getRawOriginal('is_open'),
                    ];
                } elseif ($builderTile && ($builderTile['status'] ?? 'Kosong') === 'Terisi') {
                    $status = 'Terisi';
                }

                $slots[] = [
                    'kode_slot' => $kodeSlot,
                    'status'    => $status,
                    'tenant'    => $data,
                    'price'     => ($builderTile && !empty($builderTile['price'])) ? $builderTile['price'] : $jenis->harga_sewa,
                    'size'      => ($builderTile && !empty($builderTile['size'])) ? $builderTile['size'] : null,
                    'desc'      => ($builderTile && !empty($builderTile['desc'])) ? $builderTile['desc'] : null,
                ];
            }

            $occupancyData[] = [
                'nama_area' => $jenis->jenis_tenant,
                'harga'     => $jenis->harga_sewa,
                'slots'     => $slots,
            ];
        }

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

        return view('landing.sewa', compact('occupancyData', 'activeMenus', 'recommendedMenus', 'floorPlanData'));
    }

    // 5. Halaman Proposal (cache 2 menit, bust saat ada filter)
    public function infoProposal(Request $request)
    {
        // Get dropdown lists
        $jenisUsahaList = Cache::remember('landing.public_jenis_usaha_list.v2', 600, function () {
            return Proposal::where('is_landing', true)
                ->whereNotNull('jenis_usaha')
                ->distinct()
                ->pluck('jenis_usaha');
        });

        $lokasiList = Cache::remember('landing.public_lokasi_list.v2', 600, function () {
            return Proposal::where('is_landing', true)
                ->whereNotNull('lokasi_diinginkan')
                ->distinct()
                ->pluck('lokasi_diinginkan');
        });

        // Kirim semua data publik sekali agar filter instan dan tombol reset
        // dapat mengembalikan seluruh daftar tanpa request ulang.
        $baseQuery = function() {
            return Proposal::query()
                ->where('is_landing', true)
                ->orderBy('created_at', 'desc');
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
                $q->where(function($sub) {
                    $sub->whereNull('status_spv')->orWhere('status_spv', '!=', 'rejected');
                })
                ->where(function($sub) {
                    $sub->whereNull('status_mo')->orWhere('status_mo', '!=', 'rejected');
                })
                ->where(function($sub) {
                    $sub->whereNull('status_gm')->orWhere('status_gm', '!=', 'rejected');
                });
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
                $q->where(function($sub) {
                    $sub->whereNull('status_spv')->orWhere('status_spv', '!=', 'rejected');
                })
                ->where(function($sub) {
                    $sub->whereNull('status_mo')->orWhere('status_mo', '!=', 'rejected');
                })
                ->where(function($sub) {
                    $sub->whereNull('status_gm')->orWhere('status_gm', '!=', 'rejected');
                });
            })
            ->where(function($q) {
                $q->where('di_seleksi', false)
                  ->orWhereNull('di_seleksi');
            })
            ->where('status', '!=', 'diproses')
            ->get();

        return view('landing.proposal', compact('jenisUsahaList', 'lokasiList', 'disetujui', 'ditolak', 'dalamSeleksi', 'belumDiproses'));
    }

    public function saran()
    {
        $saranGuard = PublicFormGuard::issueChallenge('saran');
        return view('landing.saran', compact('saranGuard'));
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
        return redirect()->to(route('home') . '#form-proposal');
    }

    public function storeProposal(Request $request)
    {
        // 0. Cek batas pengiriman sukses (tidak menghitung retry salah ketik)
        if ($limitError = PublicFormGuard::checkSubmissionLimit($request, 'proposal', 3)) {
            return redirect()->to(route('home') . '#form-proposal')
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['captcha_answer' => $limitError]);
        }

        // 1. Verifikasi anti-bot (honeypot, durasi pengisian minimum, dan hitungan session)
        if ($guardError = PublicFormGuard::verifySubmission($request, 'proposal', 4)) {
            return redirect()->to(route('home') . '#form-proposal')
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['captcha_answer' => $guardError]);
        }

        // 2. Validasi ketat input
        $request->validate([
            'nama_pengaju' => 'required|string|min:3|max:120',
            'email_pengaju' => 'required|email:rfc|max:150',
            'no_telepon' => 'required|string|max:25',
            'jenis_usaha' => 'required|string|in:Minuman,Makanan Ringan,Makanan Berat',
            'judul_proposal' => 'required|string|min:3|max:150',
            'deskripsi_usaha' => 'required|string|min:15|max:3000',
            'lokasi_diinginkan' => 'required|string|max:255',
            'modal_usaha' => 'nullable',
            'menu_names' => 'required|array|min:1|max:20',
            'menu_names.*' => 'required|string|min:2|max:120',
            'menu_photos' => 'nullable|array|max:20',
            'menu_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document|max:5120',
        ], [
            'nama_pengaju.min' => 'Nama lengkap minimal 3 karakter.',
            'jenis_usaha.in' => 'Kategori menu harus dipilih dari daftar yang tersedia.',
            'deskripsi_usaha.min' => 'Deskripsi singkat usaha minimal 15 karakter.',
            'menu_names.max' => 'Maksimal 20 item menu per pengajuan.',
            'menu_photos.*.max' => 'Ukuran setiap foto menu maksimal 5MB.',
            'file_proposal.max' => 'Ukuran dokumen proposal maksimal 5MB.',
        ]);

        // 3. Validasi nomor HP / WhatsApp Indonesia
        if (!PublicFormGuard::isValidIndonesianPhone($request->no_telepon)) {
            return redirect()->to(route('home') . '#form-proposal')
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['no_telepon' => 'Format nomor WhatsApp/HP tidak valid. Gunakan nomor Indonesia (awalan 08 atau +628).']);
        }

        // 4. Validasi lokasi/tipe stan harus sesuai daftar JenisTenant jika tersedia di DB
        try {
            $validLocations = JenisTenant::pluck('jenis_tenant')->all();
            if (!empty($validLocations) && !in_array($request->lokasi_diinginkan, $validLocations, true)) {
                return redirect()->to(route('home') . '#form-proposal')
                    ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                    ->withErrors(['lokasi_diinginkan' => 'Pilihan tipe stan tidak valid. Silakan pilih dari daftar yang tersedia.']);
            }
        } catch (\Throwable $e) {
            // Biarkan lanjut jika tabel jenis_tenants tidak bisa dibaca
        }

        // 5. Blokir URL / link spam pada teks input
        $fieldsToScan = [
            $request->nama_pengaju,
            $request->judul_proposal,
            $request->deskripsi_usaha,
        ];
        foreach ((array) $request->input('menu_names', []) as $menuName) {
            $fieldsToScan[] = (string) $menuName;
        }
        foreach ($fieldsToScan as $val) {
            if (PublicFormGuard::containsSpamLink($val)) {
                return redirect()->to(route('home') . '#form-proposal')
                    ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                    ->withErrors(['deskripsi_usaha' => 'Demi keamanan, formulir pengajuan tidak diperbolehkan mengandung tautan atau URL.']);
            }
        }

        // Bersihkan format angka modal usaha jika user menginput pemisah titik/koma
        $rawModal = $request->input('modal_usaha');
        $cleanModal = 0;
        if (!empty($rawModal)) {
            $cleaned = preg_replace('/[^0-9]/', '', (string)$rawModal);
            $cleanModal = !empty($cleaned) ? (float)$cleaned : 0;
        }

        $menuNames = array_map(fn($n) => strip_tags(trim((string) $n)), $request->input('menu_names', []));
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
                $extension = strtolower((string) $file->extension());
                $tempPath = $file->getRealPath();

                // Decode asli dengan GD; jika gagal (file rusak/palsu), jangan copy mentah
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

                if ($image) {
                    $filename = 'menu_' . bin2hex(random_bytes(8)) . '.jpg';
                    $fotoMenuPath = 'proposal-photos/' . $filename;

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

                    foreach ($directoriesToSave as $baseDir) {
                        $targetDir = $baseDir . '/proposal-photos';
                        if (!file_exists($targetDir)) {
                            @mkdir($targetDir, 0755, true);
                            @chmod($targetDir, 0755);
                        }
                        $destination = $targetDir . '/' . $filename;
                        imagejpeg($bg, $destination, 75);
                        // Crucial: Set 0644 read permissions so LiteSpeed web server can serve the file (fixes 403 Forbidden)
                        @chmod($destination, 0644);
                    }

                    imagedestroy($bg);
                    imagedestroy($image);
                }
            }
            $photoPaths[] = $fotoMenuPath;
        }

        $fileProposalPath = null;
        if ($request->hasFile('file_proposal') && $request->file('file_proposal')->isValid()) {
            $file = $request->file('file_proposal');
            $safeExt = strtolower((string) $file->extension());
            if (in_array($safeExt, ['pdf', 'doc', 'docx'], true)) {
                $filename = 'doc_' . bin2hex(random_bytes(8)) . '.' . $safeExt;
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
        }

        Proposal::create([
            'judul_proposal' => strip_tags(trim($request->judul_proposal)),
            'nama_pengaju' => strip_tags(trim($request->nama_pengaju)),
            'email_pengaju' => trim($request->email_pengaju),
            'no_telepon' => preg_replace('/[^0-9+]/', '', trim($request->no_telepon)),
            'deskripsi_usaha' => strip_tags(trim($request->deskripsi_usaha)),
            'jenis_usaha' => $request->jenis_usaha,
            'modal_usaha' => $cleanModal,
            'lokasi_diinginkan' => $request->lokasi_diinginkan,
            'tanggal_pengajuan' => now(),
            'status' => 'diajukan',
            'di_seleksi' => false,
            'status_spv' => 'pending',
            'status_mo' => 'pending',
            'status_gm' => 'pending',
            'is_landing' => true,
            'nama_menu' => json_encode($menuNames),
            'foto_menu_path' => json_encode($photoPaths),
            'file_proposal_path' => $fileProposalPath,
        ]);

        PublicFormGuard::recordSubmission($request, 'proposal', 600);

        return redirect()->route('info.proposal')->with('success', 'Proposal Anda berhasil disimpan dan dikirim ke Admin Pakuan Food Court. Mohon tunggu informasi selanjutnya dari Pakuan Food Court.');
    }
}
