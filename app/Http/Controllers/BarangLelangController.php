<?php

namespace App\Http\Controllers;

use App\Models\BarangLelang;
use App\Models\TenantMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BarangLelangController extends Controller
{
    /**
     * Tampilan Utama: Hanya daftar Tenant
     */
    // 1. Menampilkan Daftar Tenant (Halaman Utama)
    public function index()
    {
        $tenants = TenantMasuk::withCount('barangLelangs')->get();
        return view('admin.barang-lelang.index', compact('tenants'));
    }

    // 2. Menampilkan Semua Barang dari Semua Tenant (Halaman Baru dengan Filter)
    public function allGoods(Request $request)
    {
        $tenants = TenantMasuk::all();
        $query = BarangLelang::with('tenant');

        // Filter Tenant
        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // --- TAMBAHAN FILTER KATEGORI UNTUK ADMIN ---
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter Search
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // withQueryString() penting agar saat pindah halaman filter tidak hilang
        $barangs = $query->latest()->paginate(12)->withQueryString();

        return view('admin.barang-lelang.all-items', compact('barangs', 'tenants'));
    }

    /**
     * Tampilan Detail: Barang-barang milik tenant tertentu
     * Ini adalah "Form Baru" yang Anda maksud
     */
    public function show($id)
    {
        $tenant = TenantMasuk::with(['barangLelangs' => function($q) {
            $q->latest();
        }])->findOrFail($id);

        return view('admin.barang-lelang.tenant-items', compact('tenant'));
    }

    /**
     * Simpan Barang Baru
     */
    public function store(Request $request)
    {
        ini_set('max_execution_time', 300);
        $request->validate([
            'tenant_id' => 'required|exists:tenant_masuks,id',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga_baru' => 'required|numeric',
            'harga_second' => 'required|numeric',
            'kelayakan' => 'required|integer',
        ]);

        try {
            $data = $request->only(['tenant_id', 'nama_barang', 'kategori', 'spesifikasi', 'harga_baru', 'harga_second', 'kelayakan']);

            if ($request->filled('foto_base64')) {
                $image = str_replace('data:image/jpeg;base64,', '', $request->foto_base64);
                $image = str_replace(' ', '+', $image);
                $imageName = 'barang_lelang/' . Str::random(20) . '.jpg';
                Storage::disk('public')->put($imageName, base64_decode($image));
                $data['foto'] = $imageName;
            }

            BarangLelang::create($data);
            return redirect()->back()->with('success', 'Aset berhasil ditambah.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * UPDATE: Digunakan oleh Modal Edit & Halaman Detail
     */
    public function update(Request $request, $id)
    {
        ini_set('max_execution_time', 300);
        $barang = BarangLelang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string', // Tambahkan ini
            'harga_baru' => 'required|numeric',
            'harga_second' => 'required|numeric',
            'kelayakan' => 'required|integer',
        ]);

        try {
            $data = $request->only(['nama_barang', 'kategori', 'spesifikasi', 'harga_baru', 'harga_second', 'kelayakan']);

            // Jika ada foto baru (Base64 dari HP)
            if ($request->filled('foto_base64')) {
                if ($barang->foto) { Storage::disk('public')->delete($barang->foto); }
                $image = str_replace('data:image/jpeg;base64,', '', $request->foto_base64);
                $image = str_replace(' ', '+', $image);
                $imageName = 'barang_lelang/' . Str::random(20) . '.jpg';
                Storage::disk('public')->put($imageName, base64_decode($image));
                $data['foto'] = $imageName;
            }

            $barang->update($data);
            return redirect()->back()->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * KHUSUS UPDATE STATUS (lelang, terjual, dikembalikan)
     */
    public function updateStatus(Request $request, $id)
    {
        $barang = BarangLelang::findOrFail($id);
        $barang->update($request->only(['status', 'harga_lelang', 'pembeli']));
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    public function editItem($id)
    {
        $barang = BarangLelang::with(['tawarans' => function($q) {
            $q->orderBy('nominal_tawaran', 'desc');
        }, 'tenant'])->findOrFail($id);

        // Tambahkan variabel hargaSekarang agar View tidak error 500
        $hargaSekarang = $barang->tawarans->max('nominal_tawaran') ?? $barang->harga_second;

        return view('admin.barang-lelang.item-detail', compact('barang', 'hargaSekarang'));
    }

    public function destroy($id)
    {
        $barang = BarangLelang::findOrFail($id);
        if ($barang->foto) { Storage::disk('public')->delete($barang->foto); }
        $barang->delete();
        return redirect()->back()->with('success', 'Barang dihapus.');
    }
    public function printRecap(Request $request)
    {
        $query = BarangLelang::with('tenant');

        // Menyesuaikan laporan dengan filter yang sedang dipilih di dashboard
        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $items = $query->latest()->get();

        return view('admin.barang-lelang.print-recap', compact('items'));
    }
}
