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
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'nama_pengaju' => 'nullable|string|max:100',
            'no_whatsapp' => 'nullable|string|max:20',
            'catatan_tenant' => 'nullable|string|max:1000',
            'foto_tenant' => 'nullable|image|max:3072',
            'nama_menu' => 'required|array|min:1',
            'nama_menu.*' => 'required|string|max:150',
        ]);

        $tenant = TenantMasuk::findOrFail($request->tenant_masuk_id);

        // Upload foto tenant baru jika diisi
        $fotoTenantPath = null;
        if ($request->hasFile('foto_tenant')) {
            $fotoTenantPath = $request->file('foto_tenant')->store('submissions/tenant', 'public');
        }

        // Susun payload daftar menu & varian
        $menusPayload = [];
        $namaMenus = $request->input('nama_menu', []);
        $hargaMenus = $request->input('harga_menu', []);
        $jenisMenus = $request->input('jenis_menu', []);
        $kategoriMenus = $request->input('kategori_menu', []);
        $existingFotoPaths = $request->input('existing_foto_menu', []);
        $varianNamas = $request->input('varian_nama', []);
        $varianHargas = $request->input('varian_harga', []);

        foreach ($namaMenus as $idx => $nama) {
            if (empty(trim($nama))) continue;

            $fotoMenuPath = $existingFotoPaths[$idx] ?? null;
            if ($request->hasFile("foto_menu.$idx")) {
                $fotoMenuPath = $request->file("foto_menu.$idx")->store('submissions/menu', 'public');
            }

            $variants = [];
            if (isset($varianNamas[$idx]) && is_array($varianNamas[$idx])) {
                foreach ($varianNamas[$idx] as $vIdx => $vNama) {
                    if (!empty(trim($vNama))) {
                        $variants[] = [
                            'nama_varian' => trim($vNama),
                            'harga' => isset($varianHargas[$idx][$vIdx]) ? (int) $varianHargas[$idx][$vIdx] : 0,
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
            'nama_pengaju' => $request->nama_pengaju,
            'no_whatsapp' => $request->no_whatsapp,
            'catatan_tenant' => $request->catatan_tenant,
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
