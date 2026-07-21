<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\JenisBeritaAcara;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use App\Models\JenisTenant;
use App\Models\Invoice;
use App\Models\MenuTenant; // <--- Pastikan Model MenuTenant di-import
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BeritaAcaraController extends Controller
{
    public function index()
    {
        $beritaAcaras = BeritaAcara::all();
        return view('admin.berita-acara.index', compact('beritaAcaras'));
    }

    public function create()
    {
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        $jenisBeritaAcaras = JenisBeritaAcara::all();

        $availableSlots = [];
        $jenisTenants = JenisTenant::all();

        foreach ($jenisTenants as $jenis) {
            for ($i = 1; $i <= $jenis->jumlah_tenant; $i++) {
                $kodeSlot = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $lastTenant = TenantMasuk::where('kode_tenant', $kodeSlot)
                                ->orderBy('tanggal_sewa', 'desc')
                                ->first();

                $isOccupied = false;
                if ($lastTenant) {
                    $isOut = TenantKeluar::where('tenant_masuk_id', $lastTenant->id)->exists();
                    if (!$isOut) {
                        $isOccupied = true;
                    }
                }
                if (!$isOccupied) {
                    $availableSlots[] = $kodeSlot;
                }
            }
        }

        return view('admin.berita-acara.create', compact('tenantsAktif', 'jenisBeritaAcaras', 'availableSlots'));
    }

    public function store(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'jenis_berita_acara' => 'required',
            'nama_tenant'        => 'required',
            'kode_tenant'        => 'required',
            'tanggal'            => 'required|date',
            // Wajib isi tujuan jika jenisnya Perpindahan
            'tujuan_slot'        => 'nullable|required_if:jenis_berita_acara,Perpindahan Tenant',
            // Validasi Foto (Boleh kosong, tapi kalau ada harus gambar max 2MB)
            'foto_lampiran'      => 'nullable|image|max:2048',
            // Tambahkan ini jika Anda mau admin bisa ketik manual (misal nama menu)
            'keterangan_manual'  => 'nullable|string'
        ]);

        // 2. GENERATE NOMOR BA
        $last = BeritaAcara::orderBy('id', 'desc')->first();
        $nomor = $last ? (int)substr($last->no_berita_acara, -4) + 1 : 1;
        $no = 'BA-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        // 3. SIAPKAN ISI KETERANGAN
        $isiKeterangan = $request->keterangan_manual; // Ambil inputan manual admin dulu (jika ada)

        // LOGIKA KHUSUS 1: PERPINDAHAN TENANT (Auto-Text)
        if (stripos($request->jenis_berita_acara, 'Perpindahan') !== false && $request->tujuan_slot) {
            // Kita timpa atau gabungkan kalimatnya
            $autoText = "Perpindahan lokasi dari slot " . $request->kode_tenant . " ke slot " . $request->tujuan_slot;
            $isiKeterangan = $isiKeterangan ? $isiKeterangan . ". " . $autoText : $autoText;
        }

        // LOGIKA KHUSUS 2: UPLOAD FOTO
        if ($request->hasFile('foto_lampiran')) {
            // Simpan file ke folder 'public/lampiran_ba'
            $path = $request->file('foto_lampiran')->store('lampiran_ba', 'public');

            // Tambahkan info foto ke keterangan (agar tersimpan di database)
            // Format tag: [FOTO:path/file.jpg]
            $tagFoto = " [FOTO:" . $path . "]";
            $isiKeterangan = $isiKeterangan . $tagFoto;
        }

        // 4. SIMPAN KE DATABASE
        BeritaAcara::create([
            'no_berita_acara'    => $no,
            'nama_tenant'        => $request->nama_tenant,
            'kode_tenant'        => $request->kode_tenant,
            'jenis_berita_acara' => $request->jenis_berita_acara,
            'tanggal'            => $request->tanggal,
            'keterangan'         => $isiKeterangan, // Gabungan manual + auto text + foto
            'status_admin'       => 'approved',
            'status_mo'          => 'pending',
            'status_gm'          => 'pending',
        ]);

        return redirect()->route('admin.berita-acara.index')->with('success', 'Berita acara berhasil dibuat. Menunggu persetujuan MO dan GM.');
    }

    public function edit(BeritaAcara $beritaAcara)
    {
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();
        $jenisBeritaAcaras = JenisBeritaAcara::all();

        return view('admin.berita-acara.edit', compact('beritaAcara', 'tenantsAktif', 'jenisBeritaAcaras'));
    }

    public function update(Request $request, BeritaAcara $beritaAcara)
    {
        $request->validate([
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'jenis_berita_acara' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        $beritaAcara->update([
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'jenis_berita_acara' => $request->jenis_berita_acara,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('admin.berita-acara.index')->with('success', 'Berita acara berhasil diperbarui.');
    }

    public function destroy(BeritaAcara $beritaAcara)
    {
        // 1. Jika status BELUM FINAL (Pending), hapus saja langsung (Aman)
        if (!$beritaAcara->final_status) {
            $beritaAcara->delete();
            return redirect()->route('admin.berita-acara.index')->with('success', 'Berita Acara (Pending) berhasil dihapus.');
        }

        // 2. JIKA SUDAH FINAL, CEK KEAMANAN SEBELUM HAPUS

        // --- KASUS A: TENANT KELUAR (Bisa Auto-Rollback) ---
        if (stripos($beritaAcara->jenis_berita_acara, 'Keluar') !== false) {

             $tenant = TenantMasuk::where('kode_tenant', $beritaAcara->kode_tenant)
                                  ->where('nama_tenant', $beritaAcara->nama_tenant)
                                  ->latest('created_at')
                                  ->first();

             if ($tenant) {
                 // Hapus data di tabel TenantKeluar agar tenant aktif kembali
                 $deleted = TenantKeluar::where('tenant_masuk_id', $tenant->id)
                             ->where('tanggal_keluar', $beritaAcara->tanggal)
                             ->delete();

                 if ($deleted) {
                     $beritaAcara->delete();
                     return redirect()->route('admin.berita-acara.index')
                        ->with('success', 'Berita Acara dihapus. Status Tenant telah DIKEMBALIKAN menjadi AKTIF.');
                 }
             }
        }

        // --- KASUS B: PERPINDAHAN TENANT (Berisiko - Berikan Peringatan) ---
        elseif (stripos($beritaAcara->jenis_berita_acara, 'Perpindahan') !== false) {
             return redirect()->back()->with('error',
                'GAGAL HAPUS: Berita Acara ini sudah mengubah posisi Slot Tenant. Mohon pindahkan tenant secara manual terlebih dahulu.'
             );
        }

        // --- KASUS C: INVOICE/DENDA (Keuangan - Berikan Peringatan) ---
        elseif (stripos($beritaAcara->jenis_berita_acara, 'Kerusakan') !== false || stripos($beritaAcara->jenis_berita_acara, 'Denda') !== false) {
             return redirect()->back()->with('error',
                'GAGAL HAPUS: Berita Acara ini telah membuat Invoice Tagihan. Mohon hapus Invoice tersebut secara manual di menu Pembayaran.'
             );
        }

        // --- KASUS D: PENAMBAHAN MENU (Aman dihapus tapi menu tetap ada) ---
        // Kita izinkan hapus BA-nya saja, menunya biar admin hapus sendiri kalau mau.

        $beritaAcara->delete();
        return redirect()->route('admin.berita-acara.index')->with('success', 'Arsip Berita Acara berhasil dihapus.');
    }

    // --- FITUR APPROVAL ---
    public function handleApproval(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approved,rejected,pending', // Tambahkan pending
            'catatan' => 'nullable|string'
        ]);

        $beritaAcara = BeritaAcara::findOrFail($id);
        $role = Auth::user()->role;
        $action = $request->action;
        $now = now();

        if ($role == 'mo') {
            $beritaAcara->status_mo = $action;
            // Jika disetujui, catat waktu. Jika pending/reject, hapus waktu.
            $beritaAcara->mo_approved_at = ($action == 'approved') ? $now : null;
        } elseif ($role == 'gm') {
            $beritaAcara->status_gm = $action;
            // Jika disetujui, catat waktu. Jika pending/reject, hapus waktu.
            $beritaAcara->gm_approved_at = ($action == 'approved') ? $now : null;
        }

        if ($request->catatan) {
            $beritaAcara->keterangan .= "\n\n[Catatan {$role}]: " . $request->catatan;
        }

        // Jika ada yang mengubah ke Pending atau Rejected, pastikan final_status FALSE
        if ($action == 'pending' || $action == 'rejected') {
            $beritaAcara->final_status = false;
        }

        $beritaAcara->save();

        // Cek Finalisasi (Hanya jika semua approved)
        if ($beritaAcara->status_admin == 'approved' &&
            $beritaAcara->status_mo == 'approved' &&
            $beritaAcara->status_gm == 'approved') {

            $beritaAcara->final_status = true;
            $beritaAcara->save();
            $this->executeBusinessLogic($beritaAcara);
        }

        return redirect()->route('admin.berita-acara.index')->with('success', 'Status berhasil diperbarui.');
    }

    protected function executeBusinessLogic($ba)
    {
        Log::info("=== START BUSINESS LOGIC ===");
        Log::info("No BA: " . $ba->no_berita_acara);

        // Bersihkan data (Trim spasi)
        $jenisBA = trim($ba->jenis_berita_acara);
        $namaTenant = trim($ba->nama_tenant);
        $kodeTenant = trim($ba->kode_tenant);

        Log::info("Jenis BA Terbaca: '{$jenisBA}'");

        // CARI TENANT
        $tenant = TenantMasuk::where('kode_tenant', $kodeTenant)
                             ->where('nama_tenant', $namaTenant)
                             ->latest('created_at')
                             ->first();

        if (!$tenant) {
            Log::error("GAGAL: Tenant tidak ditemukan. Database cari: Kode='{$kodeTenant}', Nama='{$namaTenant}'");
            return;
        }

        Log::info("Tenant Ditemukan ID: " . $tenant->id);

        // --- KASUS 1: PERPINDAHAN TENANT ---
        if (stripos($jenisBA, 'Perpindahan') !== false) {
            Log::info("Masuk Logika: Perpindahan Tenant");

            if (preg_match('/ke slot\s+(.*)/i', $ba->keterangan, $matches)) {
                $slotBaru = trim($matches[1]);
                $tenant->update(['kode_tenant' => $slotBaru]);
                Log::info("SUKSES: Tenant dipindahkan ke " . $slotBaru);
            } else {
                Log::warning("GAGAL REGEX: Keterangan tidak valid (harus ada kata 'ke slot ...')");
            }
        }

        // --- KASUS 2: TENANT KELUAR ---
        elseif (stripos($jenisBA, 'Keluar') !== false) {
            Log::info("Masuk Logika: Tenant Keluar");

            $sudahKeluar = TenantKeluar::where('tenant_masuk_id', $tenant->id)->exists();
            if (!$sudahKeluar) {
                TenantKeluar::create([
                    'tenant_masuk_id' => $tenant->id,
                    'tanggal_keluar'  => $ba->tanggal,
                    'keterangan'      => 'Auto dari BA: ' . $ba->no_berita_acara
                ]);
                Log::info("SUKSES: Data Tenant Keluar dibuat.");
            }
        }

        // --- KASUS 3: KERUSAKAN / DENDA ---
        elseif (stripos($jenisBA, 'Kerusakan') !== false || stripos($jenisBA, 'Denda') !== false) {
            Log::info("Masuk Logika: Invoice Denda");

            $lastInv = Invoice::orderBy('id', 'desc')->first();
            $nomorInv = $lastInv ? (int)substr($lastInv->kode_invoice, -4) + 1 : 1;
            $kodeInv = 'INV-' . str_pad($nomorInv, 4, '0', STR_PAD_LEFT);

            $jumlahDenda = 100000;
            if (preg_match('/Rp\s?([\d\.]+)/', $ba->keterangan, $matches)) {
                $cleanNumber = str_replace('.', '', $matches[1]);
                $jumlahDenda = (int)$cleanNumber;
            }

            Invoice::create([
                'kode_invoice'        => $kodeInv,
                'nama_tenant'         => $tenant->nama_tenant,
                'kode_tenant'         => $tenant->kode_tenant,
                'tenant_masuk_id'     => $tenant->id,
                'jumlah_tagihan'      => $jumlahDenda,
                'tanggal_jatuh_tempo' => now()->addDays(3),
                'status'              => 'pending',
                'periode'             => 'harian',
                'bulan'               => date('m'),
                'tahun'               => date('Y'),
            ]);
            Log::info("SUKSES: Invoice Denda Dibuat Rp " . $jumlahDenda);
        }

        // --- KASUS 4: PENAMBAHAN MENU (BARU) ---
        elseif (stripos($jenisBA, 'Menu') !== false && (stripos($jenisBA, 'Tambah') !== false || stripos($jenisBA, 'Penambahan') !== false)) {
            Log::info("Masuk Logika: Penambahan Menu");

            // Ambil nama menu dari keterangan: "Penambahan menu Nasi Goreng Spesial"
            if (preg_match('/menu\s+(.*)/i', $ba->keterangan, $matches)) {
                $namaMenu = trim($matches[1]);

                // Bersihkan karakter aneh di ujung
                $namaMenu = str_replace(['.', ','], '', $namaMenu);

                MenuTenant::create([
                    'tenant_masuk_id' => $tenant->id,
                    'nama_menu'       => $namaMenu,
                    'jenis_menu'      => 'Makanan', // Default
                    'kategori_menu'   => 'Reguler', // Default
                    'foto_menu_path'  => null
                ]);

                Log::info("SUKSES: Menu '{$namaMenu}' ditambahkan.");
            } else {
                Log::warning("GAGAL REGEX MENU: Tidak ditemukan kata 'menu ...' di keterangan.");
            }
        }

        else {
            Log::warning("SKIP: Jenis BA '{$jenisBA}' tidak cocok dengan logika otomatisasi.");
        }

        Log::info("=== END BUSINESS LOGIC ===");
    }
    // Tambahkan method ini di dalam class BeritaAcaraController
    public function show(BeritaAcara $beritaAcara)
    {
        // Mengambil data terkait jika diperlukan (opsional)
        // $beritaAcara->load('tenant');

        return view('admin.berita-acara.show', compact('beritaAcara'));
    }
    public function print($id)
    {
        $ba = BeritaAcara::findOrFail($id);

        // Logic untuk memisahkan teks keterangan dan foto (sama seperti di halaman show)
        $ba->pureKeterangan = preg_replace('/\[FOTO:.*?\]/', '', $ba->keterangan);
        preg_match('/\[FOTO:(.*?)\]/', $ba->keterangan, $matches);
        $ba->photoPath = $matches[1] ?? null;

        return view('admin.berita-acara.print', compact('ba'));
    }
}
