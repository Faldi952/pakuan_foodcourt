<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\JenisMenu;
use App\Models\MenuSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TenantMenuSubmissionController extends Controller
{
    /**
     * Tampilkan halaman publik pengisian menu mandiri oleh tenant.
     */
    public function index()
    {
        $tenants = TenantMasuk::orderBy('nama_tenant', 'asc')->get(['id', 'nama_tenant', 'kode_tenant']);
        $jenisMenus = JenisMenu::all(['jenis_menu']);

        return view('landing.pengajuan-menu', compact('tenants', 'jenisMenus'));
    }

    /**
     * API AJAX untuk mengambil data menu aktif & info tenant yang dipilih.
     */
    public function getTenantData($id)
    {
        $tenant = TenantMasuk::with(['menus.variants'])->find($id);

        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'Tenant tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'tenant' => [
                'id' => $tenant->id,
                'nama_tenant' => $tenant->nama_tenant,
                'kode_tenant' => $tenant->kode_tenant,
                'nama_pemilik' => $tenant->nama_pemilik,
                'foto_tenant_url' => $tenant->foto_tenant_path ? asset('storage/' . $tenant->foto_tenant_path) : null,
            ],
            'menus' => $tenant->menus->map(function ($m) {
                // Kelompokkan: rasa (tipe varian), ukuran (tipe ukuran dengan parent_id), dan topping (tipe addon)
                $rasaList = $m->variants->where('tipe', '===', 'varian');
                $toppingList = $m->variants->where('tipe', '===', 'addon');
                
                // Fallback untuk varian legacy tanpa parent_id jika ada
                $formattedVariants = [];

                foreach ($rasaList as $r) {
                    $ukurans = $m->variants->where('tipe', '===', 'ukuran')->where('parent_id', $r->id)->map(function ($u) {
                        return [
                            'id' => $u->id,
                            'nama_ukuran' => $u->nama_varian,
                            'harga' => $u->harga,
                        ];
                    })->values()->all();

                    $formattedVariants[] = [
                        'id' => $r->id,
                        'nama_varian' => $r->nama_varian,
                        'harga' => $r->harga,
                        'tipe' => 'varian',
                        'ukurans' => $ukurans,
                    ];
                }

                // Jika ada rasa legacy yang belum tercakup
                if ($rasaList->isEmpty() && $m->variants->where('tipe', '!=', 'addon')->isNotEmpty()) {
                    foreach ($m->variants->where('tipe', '!=', 'addon') as $legacyV) {
                        $formattedVariants[] = [
                            'id' => $legacyV->id,
                            'nama_varian' => $legacyV->nama_varian,
                            'harga' => $legacyV->harga,
                            'tipe' => 'varian',
                            'ukurans' => [],
                        ];
                    }
                }

                $formattedToppings = $toppingList->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'nama_topping' => $t->nama_varian,
                        'harga' => $t->harga,
                        'tipe' => 'addon',
                    ];
                })->values()->all();

                return [
                    'id' => $m->id,
                    'nama_menu' => $m->nama_menu,
                    'harga_menu' => $m->harga_menu,
                    'jenis_menu' => $m->jenis_menu,
                    'kategori_menu' => $m->kategori_menu,
                    'foto_url' => $m->foto_menu_path ? asset('storage/' . $m->foto_menu_path) : null,
                    'foto_path' => $m->foto_menu_path,
                    'variants' => $formattedVariants,
                    'toppings' => $formattedToppings,
                ];
            }),
        ]);
    }

    /**
     * Simpan pengajuan menu dari tenant ke tabel menu_submissions (Status: Pending).
     */
    public function store(Request $request)
    {
        $tenant = TenantMasuk::findOrFail($request->tenant_masuk_id);

        $rules = [
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'nama_menu' => 'required|array|min:1',
            'nama_menu.*' => 'required|string|max:150',
            'harga_menu' => 'required|array',
        ];

        // Jika tenant belum punya foto, maka foto_tenant Wajib diupload
        if (!$tenant->foto_tenant_path) {
            $rules['foto_tenant'] = 'required|image|max:3072';
        } else {
            $rules['foto_tenant'] = 'nullable|image|max:3072';
        }

        $request->validate($rules, [
            'foto_tenant.required' => 'Foto Gerai / Tenant wajib diupload!',
            'nama_menu.required' => 'Minimal harus ada 1 menu yang didaftarkan.',
            'nama_menu.*.required' => 'Nama menu tidak boleh kosong.',
        ]);

        // Upload foto tenant baru jika diisi
        $fotoTenantPath = null;
        if ($request->hasFile('foto_tenant')) {
            $fotoTenantPath = $request->file('foto_tenant')->store('submissions/tenant', 'public');
        } elseif ($tenant->foto_tenant_path) {
            $fotoTenantPath = $tenant->foto_tenant_path;
        }

        // Susun payload daftar menu & varian (dengan nested ukuran) & topping
        $menusPayload = [];
        $namaMenus = $request->input('nama_menu', []);
        $hargaMenus = $request->input('harga_menu', []);
        $jenisMenus = $request->input('jenis_menu', []);
        $kategoriMenus = $request->input('kategori_menu', []);
        $existingFotoPaths = $request->input('existing_foto_menu', []);

        // Input varian rasa & ukuran per varian
        // varian_nama[$mIdx][$vIdx], varian_harga[$mIdx][$vIdx]
        // ukuran_nama[$mIdx][$vIdx][], ukuran_harga[$mIdx][$vIdx][]
        $varianNamas = $request->input('varian_nama', []);
        $varianHargas = $request->input('varian_harga', []);
        $ukuranNamas = $request->input('ukuran_nama', []);
        $ukuranHargas = $request->input('ukuran_harga', []);

        // Input topping per menu
        // topping_nama[$mIdx][], topping_harga[$mIdx][]
        $toppingNamas = $request->input('topping_nama', []);
        $toppingHargas = $request->input('topping_harga', []);

        foreach ($namaMenus as $idx => $nama) {
            if (empty(trim($nama))) continue;

            $fotoMenuPath = $existingFotoPaths[$idx] ?? null;
            if ($request->hasFile("foto_menu.$idx")) {
                $fotoMenuPath = $request->file("foto_menu.$idx")->store('submissions/menu', 'public');
            }

            $variants = [];

            // 1. Varian Rasa & Ukuran di dalam Varian Rasa tersebut
            if (isset($varianNamas[$idx]) && is_array($varianNamas[$idx])) {
                foreach ($varianNamas[$idx] as $vIdx => $vNama) {
                    if (!empty(trim($vNama))) {
                        $subUkurans = [];
                        if (isset($ukuranNamas[$idx][$vIdx]) && is_array($ukuranNamas[$idx][$vIdx])) {
                            foreach ($ukuranNamas[$idx][$vIdx] as $uIdx => $uNama) {
                                if (!empty(trim($uNama))) {
                                    $subUkurans[] = [
                                        'nama_ukuran' => trim($uNama),
                                        'harga' => isset($ukuranHargas[$idx][$vIdx][$uIdx]) ? (int) $ukuranHargas[$idx][$vIdx][$uIdx] : 0,
                                        'tipe' => 'ukuran',
                                    ];
                                }
                            }
                        }

                        $variants[] = [
                            'nama_varian' => trim($vNama),
                            'harga' => isset($varianHargas[$idx][$vIdx]) ? (int) $varianHargas[$idx][$vIdx] : 0,
                            'tipe' => 'varian',
                            'ukurans' => $subUkurans,
                        ];
                    }
                }
            }

            // 2. Topping Ekstra (Tingkat Menu)
            $toppings = [];
            if (isset($toppingNamas[$idx]) && is_array($toppingNamas[$idx])) {
                foreach ($toppingNamas[$idx] as $tIdx => $tNama) {
                    if (!empty(trim($tNama))) {
                        $toppings[] = [
                            'nama_topping' => trim($tNama),
                            'harga' => isset($toppingHargas[$idx][$tIdx]) ? (int) $toppingHargas[$idx][$tIdx] : 0,
                            'tipe' => 'addon',
                        ];
                    }
                }
            }

            $menusPayload[] = [
                'nama_menu' => trim($nama),
                'harga_menu' => (int) ($hargaMenus[$idx] ?? 0),
                'jenis_menu' => $jenisMenus[$idx] ?? null,
                'kategori_menu' => $kategoriMenus[$idx] ?? null,
                'foto_path' => $fotoMenuPath,
                'variants' => $variants,
                'toppings' => $toppings,
            ];
        }

        $submission = MenuSubmission::create([
            'tenant_masuk_id' => $tenant->id,
            'nama_pengaju' => $tenant->nama_pemilik,
            'no_whatsapp' => $tenant->no_whatsapp,
            'catatan_tenant' => null,
            'foto_tenant_path' => $fotoTenantPath,
            'status' => 'pending',
            'payload_json' => $menusPayload,
        ]);

        return redirect()->route('pengajuan-menu.sukses', $submission->id);
    }

    /**
     * Halaman konfirmasi sukses setelah kirim pengajuan.
     */
    public function sukses($id)
    {
        $submission = MenuSubmission::with('tenant')->findOrFail($id);
        return view('landing.pengajuan-menu-sukses', compact('submission'));
    }
}
