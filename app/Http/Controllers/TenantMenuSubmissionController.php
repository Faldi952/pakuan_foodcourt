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
                return [
                    'id' => $m->id,
                    'nama_menu' => $m->nama_menu,
                    'harga_menu' => $m->harga_menu,
                    'jenis_menu' => $m->jenis_menu,
                    'kategori_menu' => $m->kategori_menu,
                    'foto_url' => $m->foto_menu_path ? asset('storage/' . $m->foto_menu_path) : null,
                    'foto_path' => $m->foto_menu_path,
                    'variants' => $m->variants->map(function ($v) {
                        return [
                            'nama_varian' => $v->nama_varian,
                            'harga' => $v->harga,
                            'tipe' => $v->tipe ?? 'varian',
                        ];
                    }),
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

        // Susun payload daftar menu & varian & topping
        $menusPayload = [];
        $namaMenus = $request->input('nama_menu', []);
        $hargaMenus = $request->input('harga_menu', []);
        $jenisMenus = $request->input('jenis_menu', []);
        $kategoriMenus = $request->input('kategori_menu', []);
        $existingFotoPaths = $request->input('existing_foto_menu', []);
        $ukuranNamas = $request->input('ukuran_nama', []);
        $ukuranHargas = $request->input('ukuran_harga', []);
        $varianNamas = $request->input('varian_nama', []);
        $varianHargas = $request->input('varian_harga', []);
        $toppingNamas = $request->input('topping_nama', []);
        $toppingHargas = $request->input('topping_harga', []);

        foreach ($namaMenus as $idx => $nama) {
            if (empty(trim($nama))) continue;

            $fotoMenuPath = $existingFotoPaths[$idx] ?? null;
            if ($request->hasFile("foto_menu.$idx")) {
                $fotoMenuPath = $request->file("foto_menu.$idx")->store('submissions/menu', 'public');
            }

            $variants = [];
            // 1. Pilihan Ukuran (Opsional)
            if (isset($ukuranNamas[$idx]) && is_array($ukuranNamas[$idx])) {
                foreach ($ukuranNamas[$idx] as $uIdx => $uNama) {
                    if (!empty(trim($uNama))) {
                        $variants[] = [
                            'nama_varian' => trim($uNama),
                            'harga' => isset($ukuranHargas[$idx][$uIdx]) ? (int) $ukuranHargas[$idx][$uIdx] : 0,
                            'tipe' => 'ukuran',
                        ];
                    }
                }
            }

            // 2. Varian Rasa / Jenis (Opsional)
            if (isset($varianNamas[$idx]) && is_array($varianNamas[$idx])) {
                foreach ($varianNamas[$idx] as $vIdx => $vNama) {
                    if (!empty(trim($vNama))) {
                        $variants[] = [
                            'nama_varian' => trim($vNama),
                            'harga' => isset($varianHargas[$idx][$vIdx]) ? (int) $varianHargas[$idx][$vIdx] : 0,
                            'tipe' => 'varian',
                        ];
                    }
                }
            }

            // 3. Topping / Add-on (Opsional)
            if (isset($toppingNamas[$idx]) && is_array($toppingNamas[$idx])) {
                foreach ($toppingNamas[$idx] as $tIdx => $tNama) {
                    if (!empty(trim($tNama))) {
                        $variants[] = [
                            'nama_varian' => trim($tNama),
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
