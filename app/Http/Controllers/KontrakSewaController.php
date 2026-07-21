<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\KontrakSewa;
use Illuminate\Http\Request;

class KontrakSewaController extends Controller
{
    public function index()
    {
        // Ambil semua data Kontrak Sewa beserta data Tenant-nya
        // Kita gunakan variabel $kontrak agar sesuai dengan view
        $kontrak = KontrakSewa::with('tenantMasuk')->get();

        return view('admin.kontrak-sewa.index', compact('kontrak'));
    }

    public function create()
    {
        // Sesuaikan 'keluar' menjadi 'tenantKeluar' sesuai Model Anda
        $tenants = TenantMasuk::whereDoesntHave('tenantKeluar')
            ->whereDoesntHave('kontrakSewa')
            ->get();

        return view('admin.kontrak-sewa.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'nullable|string',
        ]);

        KontrakSewa::create($request->all());

        return redirect()->route('admin.kontrak-sewa.index')->with('success', 'Kontrak sewa berhasil dibuat.');
    }

    // FUNGSI BARU: Untuk menampilkan dokumen digital
    public function show(KontrakSewa $kontrakSewa)
    {
        return view('admin.kontrak-sewa.show', compact('kontrakSewa'));
    }

    public function edit(KontrakSewa $kontrakSewa)
    {
        return view('admin.kontrak-sewa.edit', compact('kontrakSewa'));
    }

    public function update(Request $request, KontrakSewa $kontrakSewa)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'nullable|string',
        ]);

        $kontrakSewa->update($request->all());

        return redirect()->route('admin.kontrak-sewa.index')->with('success', 'Kontrak sewa berhasil diperbarui.');
    }

    public function destroy(KontrakSewa $kontrakSewa)
    {
        $kontrakSewa->delete();
        return redirect()->route('admin.kontrak-sewa.index')->with('success', 'Kontrak sewa berhasil dihapus.');
    }
}
