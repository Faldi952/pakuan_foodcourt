<?php

namespace App\Http\Controllers;

use App\Models\TenantAccount;
use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\MenuVariant;
use App\Models\MenuSubmission;
use App\Models\JenisMenu;
use App\Models\JenisTenant;
use App\Services\TenantFinance;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\KontrakSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TenantAuthController extends Controller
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

    public function showLoginForm()
    {
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.dashboard');
        }

        $activeTenants = TenantMasuk::whereHas('account', function ($q) {
                $q->where('status', 'aktif');
            })
            ->whereDoesntHave('tenantKeluar')
            ->orderBy('nama_tenant')
            ->get(['id', 'nama_tenant', 'kode_tenant']);

        return response()->view('tenant.login', compact('activeTenants'))->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')->header('Pragma', 'no-cache');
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

        $accounts = TenantAccount::with('tenantMasuk')
            ->whereHas('tenantMasuk', function ($query) use ($identifier) {
                $query->whereRaw('LOWER(TRIM(nama_tenant)) = ?', [strtolower($identifier)])
                      ->orWhereRaw('LOWER(TRIM(kode_tenant)) = ?', [strtolower($identifier)]);
            })
            ->get();

        $matchedAccount = null;
        foreach ($accounts as $acc) {
            if (Hash::check($request->password, $acc->password)) {
                $matchedAccount = $acc;
                break;
            }
        }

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

        return redirect()->route('tenant.dashboard');
    }

    public function dashboard(Request $request, TenantFinance $finance)
    {
        $account = Auth::guard('tenant')->user();
        $tenant = $account ? $account->tenantMasuk()->with(['menus.variants', 'barangs'])->first() : null;

        if (! $tenant) {
            Auth::guard('tenant')->logout();
            return redirect()->route('tenant.login')->withErrors([
                'nama_tenant' => 'Sesi berakhir atau data tenant tidak ditemukan.',
            ]);
        }

        $jenisMenus = JenisMenu::orderBy('jenis_menu')->get();

        $submissions = MenuSubmission::where('tenant_masuk_id', $tenant->id)
            ->latest()
            ->take(25)
            ->get();

        $financialSummary = $finance->summary($tenant);
        $invoices = $finance->invoices($tenant)->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(8, ['*'], 'invoice_page')->withQueryString()->appends(['panel' => 'tagihan']);
        $pembayarans = $finance->payments($tenant)->with('invoice')->orderByDesc('tanggal_pembayaran')->orderByDesc('id')
            ->paginate(8, ['*'], 'payment_page')->withQueryString()->appends(['panel' => 'pembayaran']);
        $jenisTenants = JenisTenant::orderBy('jenis_tenant')->get();

        $kontrak = KontrakSewa::where('tenant_masuk_id', $tenant->id)
            ->latest()
            ->first();

        return view('tenant.dashboard', compact(
            'tenant',
            'account',
            'jenisMenus',
            'submissions',
            'invoices',
            'pembayarans',
            'kontrak',
            'financialSummary',
            'jenisTenants',
            'finance'
        ));
    }

    /**
     * Edit Foto Tenant langsung (TANPA perlu ACC Admin).
     */
    public function updateFotoTenant(Request $request)
    {
        $account = Auth::guard('tenant')->user();
        $tenant = $account ? $account->tenantMasuk : null;

        if (! $tenant) {
            abort(403, 'Data tenant tidak ditemukan.');
        }

        $request->validate([
            'foto_tenant' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'foto_tenant.required' => 'Silakan pilih file foto stan/gerai terlebih dahulu.',
            'foto_tenant.image'    => 'File harus berupa gambar (JPG, PNG, WEBP).',
            'foto_tenant.max'      => 'Ukuran foto maksimal 3 MB.',
        ]);

        if ($tenant->foto_tenant_path && !str_starts_with($tenant->foto_tenant_path, 'submissions/')) {
            Storage::disk('public')->delete($tenant->foto_tenant_path);
        }

        $path = $request->file('foto_tenant')->store('tenant', 'public');
        $tenant->update(['foto_tenant_path' => $path]);

        $this->clearLandingCache($tenant->id);

        return back()->with('success', 'Foto gerai/tenant berhasil diperbarui secara langsung!');
    }

    /**
     * Edit Harga Menu, Foto Menu, & Harga Varian langsung (TANPA perlu ACC Admin).
     */
    public function quickUpdateMenu(Request $request, MenuTenant $menu)
    {
        $account = Auth::guard('tenant')->user();
        $tenant = $account ? $account->tenantMasuk : null;

        if (! $tenant || (int) $menu->tenant_masuk_id !== (int) $tenant->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah menu ini.');
        }

        $request->validate([
            'harga_menu'       => 'required|numeric|min:0',
            'foto_menu'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'variant_prices'   => 'nullable|array',
            'variant_prices.*' => 'nullable|numeric|min:0',
        ]);

        $fotoPath = $menu->foto_menu_path;
        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu_path && !str_starts_with($menu->foto_menu_path, 'submissions/')) {
                Storage::disk('public')->delete($menu->foto_menu_path);
            }
            $fotoPath = $request->file('foto_menu')->store('menu', 'public');
        }

        $menu->update([
            'harga_menu'     => (int) $request->harga_menu,
            'foto_menu_path' => $fotoPath,
        ]);

        // Update harga varian/ukuran/topping jika disertakan
        if ($request->has('variant_prices') && is_array($request->variant_prices)) {
            foreach ($request->variant_prices as $variantId => $vPrice) {
                if ($vPrice !== null && $vPrice !== '') {
                    MenuVariant::where('id', $variantId)
                        ->where('menu_tenant_id', $menu->id)
                        ->update(['harga' => (int) $vPrice]);
                }
            }
        }

        $this->clearLandingCache($tenant->id);

        return back()->with('success', 'Harga & foto menu "' . $menu->nama_menu . '" berhasil diperbarui (tanpa perlu ACC Admin)!');
    }

    /**
     * Pengajuan Tambah Menu, Ganti Menu, atau Hapus Menu (WAJIB Persetujuan Admin).
     * Akan masuk ke tabel menu_submissions dan terhubung dengan Admin Pengajuan Menu.
     */
    public function submitMenuRequest(Request $request)
    {
        $account = Auth::guard('tenant')->user();
        $tenant = $account ? $account->tenantMasuk : null;

        if (! $tenant) {
            abort(403, 'Data tenant tidak ditemukan.');
        }

        $actionType = $request->input('action_type'); // tambah_menu | ganti_menu | hapus_menu

        if (! in_array($actionType, ['tambah_menu', 'ganti_menu', 'hapus_menu'])) {
            return back()->withErrors(['action_type' => 'Jenis pengajuan tidak valid.']);
        }

        // 1. HAPUS MENU
        if ($actionType === 'hapus_menu') {
            $request->validate([
                'target_menu_id' => 'required|exists:menu_tenants,id',
                'catatan_tenant' => 'required|string|max:500',
            ], [
                'target_menu_id.required' => 'Pilih menu yang ingin diajukan untuk dihapus.',
                'catatan_tenant.required' => 'Alasan penghapusan menu wajib diisi.',
            ]);

            $targetMenu = MenuTenant::where('id', $request->target_menu_id)
                ->where('tenant_masuk_id', $tenant->id)
                ->firstOrFail();

            $payload = [[
                'action_type'    => 'hapus_menu',
                'target_menu_id' => $targetMenu->id,
                'old_nama_menu'  => $targetMenu->nama_menu,
                'nama_menu'      => $targetMenu->nama_menu,
                'harga_menu'     => (int) $targetMenu->harga_menu,
                'jenis_menu'     => $targetMenu->jenis_menu,
                'kategori_menu'  => $targetMenu->kategori_menu,
                'foto_path'      => $targetMenu->foto_menu_path,
                'variants'       => [],
                'toppings'       => [],
            ]];

            MenuSubmission::create([
                'tenant_masuk_id'  => $tenant->id,
                'nama_pengaju'     => $tenant->nama_pemilik,
                'no_whatsapp'      => $tenant->no_whatsapp,
                'catatan_tenant'   => '[HAPUS MENU: ' . $targetMenu->nama_menu . '] ' . trim($request->catatan_tenant),
                'foto_tenant_path' => null,
                'status'           => 'pending',
                'payload_json'     => $payload,
            ]);

            return back()->with('success', 'Pengajuan HAPUS menu "' . $targetMenu->nama_menu . '" berhasil dikirim ke Admin dan menunggu persetujuan!');
        }

        // 2. TAMBAH MENU ATAU GANTI MENU
        $rules = [
            'nama_menu'      => 'required|string|max:150',
            'harga_menu'     => 'required|numeric|min:0',
            'jenis_menu'     => 'nullable|string|max:100',
            'kategori_menu'  => 'nullable|string|max:100',
            'foto_menu'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'catatan_tenant' => 'nullable|string|max:500',
        ];

        if ($actionType === 'ganti_menu') {
            $rules['target_menu_id'] = 'required|exists:menu_tenants,id';
        }

        $request->validate($rules, [
            'target_menu_id.required' => 'Pilih menu lama yang ingin diganti.',
            'nama_menu.required'      => 'Nama menu wajib diisi.',
            'harga_menu.required'     => 'Harga menu wajib diisi.',
        ]);

        $targetMenu = null;
        if ($actionType === 'ganti_menu') {
            $targetMenu = MenuTenant::with('variants')
                ->where('id', $request->target_menu_id)
                ->where('tenant_masuk_id', $tenant->id)
                ->firstOrFail();
        }

        $fotoMenuPath = $targetMenu ? $targetMenu->foto_menu_path : null;
        if ($request->hasFile('foto_menu')) {
            $fotoMenuPath = $request->file('foto_menu')->store('submissions/menu', 'public');
        }

        // Susun Varian Rasa & Ukuran
        $variants = [];
        $varianNamas = $request->input('varian_nama', []);
        $varianHargas = $request->input('varian_harga', []);
        $ukuranNamas = $request->input('ukuran_nama', []);
        $ukuranHargas = $request->input('ukuran_harga', []);

        if (is_array($varianNamas)) {
            foreach ($varianNamas as $vIdx => $vNama) {
                if (!empty(trim($vNama))) {
                    $subUkurans = [];
                    if (isset($ukuranNamas[$vIdx]) && is_array($ukuranNamas[$vIdx])) {
                        foreach ($ukuranNamas[$vIdx] as $uIdx => $uNama) {
                            if (!empty(trim($uNama))) {
                                $subUkurans[] = [
                                    'nama_ukuran' => trim($uNama),
                                    'harga'       => isset($ukuranHargas[$vIdx][$uIdx]) ? (int) $ukuranHargas[$vIdx][$uIdx] : 0,
                                    'tipe'        => 'ukuran',
                                ];
                            }
                        }
                    }

                    $variants[] = [
                        'nama_varian' => trim($vNama),
                        'harga'       => isset($varianHargas[$vIdx]) ? (int) $varianHargas[$vIdx] : 0,
                        'tipe'        => 'varian',
                        'ukurans'     => $subUkurans,
                    ];
                }
            }
        }

        // Susun Topping Ekstra
        $toppings = [];
        $toppingNamas = $request->input('topping_nama', []);
        $toppingHargas = $request->input('topping_harga', []);

        if (is_array($toppingNamas)) {
            foreach ($toppingNamas as $tIdx => $tNama) {
                if (!empty(trim($tNama))) {
                    $toppings[] = [
                        'nama_topping' => trim($tNama),
                        'harga'        => isset($toppingHargas[$tIdx]) ? (int) $toppingHargas[$tIdx] : 0,
                        'tipe'         => 'addon',
                    ];
                }
            }
        }

        $itemPayload = [
            'action_type'       => $actionType,
            'target_menu_id'    => $targetMenu ? $targetMenu->id : null,
            'old_nama_menu'     => $targetMenu ? $targetMenu->nama_menu : null,
            'old_harga_menu'    => $targetMenu ? (int) $targetMenu->harga_menu : null,
            'old_jenis_menu'    => $targetMenu ? $targetMenu->jenis_menu : null,
            'old_kategori_menu' => $targetMenu ? $targetMenu->kategori_menu : null,
            'old_foto_path'     => $targetMenu ? $targetMenu->foto_menu_path : null,
            'nama_menu'         => trim($request->nama_menu),
            'harga_menu'        => (int) $request->harga_menu,
            'jenis_menu'        => $request->jenis_menu ?: '-',
            'kategori_menu'     => $request->kategori_menu ?: '-',
            'foto_path'         => $fotoMenuPath,
            'variants'          => $variants,
            'toppings'          => $toppings,
        ];

        $labelPrefix = $actionType === 'tambah_menu'
            ? '[TAMBAH MENU BARU: ' . trim($request->nama_menu) . '] '
            : '[GANTI MENU: ' . ($targetMenu->nama_menu ?? '-') . ' -> ' . trim($request->nama_menu) . '] ';

        MenuSubmission::create([
            'tenant_masuk_id'  => $tenant->id,
            'nama_pengaju'     => $tenant->nama_pemilik,
            'no_whatsapp'      => $tenant->no_whatsapp,
            'catatan_tenant'   => $labelPrefix . trim($request->catatan_tenant ?? ''),
            'foto_tenant_path' => null,
            'status'           => 'pending',
            'payload_json'     => [$itemPayload],
        ]);

        $msg = $actionType === 'tambah_menu'
            ? 'Pengajuan TAMBAH menu baru "' . trim($request->nama_menu) . '" berhasil dikirim ke Admin!'
            : 'Pengajuan GANTI menu "' . ($targetMenu->nama_menu ?? '') . '" menjadi "' . trim($request->nama_menu) . '" berhasil dikirim ke Admin!';

        return back()->with('success', $msg);
    }

    public function submitRelocationRequest(Request $request)
    {
        $tenant = Auth::guard('tenant')->user()?->tenantMasuk;
        abort_unless($tenant, 403, 'Data tenant tidak ditemukan.');
        $data = $request->validate([
            'jenis_tenant_id' => 'required|integer|exists:jenis_tenants,id',
            'catatan_tenant' => 'required|string|max:500',
        ], [
            'jenis_tenant_id.required' => 'Pilih jenis tenant tujuan.',
            'catatan_tenant.required' => 'Isi alasan pengajuan pindah lokasi.',
        ]);

        DB::transaction(function () use ($tenant, $data) {
            TenantMasuk::whereKey($tenant->id)->lockForUpdate()->firstOrFail();
            $pending = MenuSubmission::where('tenant_masuk_id', $tenant->id)
                ->whereIn('status', ['pending', 'test_food'])
                ->where('payload_json->[0]->action_type', 'pindah_lokasi')->exists();
            if ($pending) {
                throw ValidationException::withMessages(['jenis_tenant_id' => 'Pengajuan pindah lokasi Anda masih diproses. Tunggu keputusan admin.']);
            }
            $jenis = JenisTenant::findOrFail($data['jenis_tenant_id']);
            MenuSubmission::create([
                'tenant_masuk_id' => $tenant->id,
                'nama_pengaju' => $tenant->nama_pemilik,
                'no_whatsapp' => $tenant->no_whatsapp,
                'catatan_tenant' => $data['catatan_tenant'],
                'status' => 'pending',
                'payload_json' => [[
                    'action_type' => 'pindah_lokasi',
                    'jenis_tenant_id' => $jenis->id,
                    'jenis_tenant' => $jenis->jenis_tenant,
                    'kode_tenant_asal' => $tenant->kode_tenant,
                    'kode_jenis_tujuan' => $jenis->kode_tenant,
                    'harga_sewa' => $jenis->harga_sewa,
                ]],
            ]);
        });

        return redirect()->route('tenant.dashboard', ['panel' => 'status-pengajuan'])
            ->with('success', 'Pengajuan pindah lokasi terkirim. Admin akan meninjau jenis tenant dan ketersediaan lokasi.');
    }

    public function logout(Request $request)
    {
        Auth::guard('tenant')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login')->with('status', 'Anda telah berhasil keluar dari Portal Tenant.');
    }
}
