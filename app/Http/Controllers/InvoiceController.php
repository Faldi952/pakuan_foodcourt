<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\TenantMasuk;
use Illuminate\Http\Request;
use App\Models\TenantKeluar;
use App\Models\JenisTenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Tambahan jika perlu transaksi

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query();

        // Logika Pencarian Nama Tenant
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_tenant', 'LIKE', "%{$search}%")
                ->orWhere('kode_invoice', 'LIKE', "%{$search}%");
        }

        $invoices = $query->orderBy('created_at', 'desc')->get();
        return view('admin.pembayaran.invoice.index', compact('invoices'));
    }

    public function create()
    {
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        $bulanOptions = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        $tahunOptions = [];
        for ($i = 2025; $i <= 2030; $i++) {
            $tahunOptions[$i] = $i;
        }

        return view('admin.pembayaran.invoice.create', compact('tenantsAktif', 'bulanOptions', 'tahunOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'periode' => 'required|in:bulanan,mingguan,harian',
            'bulan' => 'required|string|size:2',
            'tahun' => 'required|string|size:4',
        ]);

        $tenant = TenantMasuk::find($request->tenant_masuk_id);
        $jenisTenant = JenisTenant::where('kode_tenant', substr($tenant->kode_tenant, 0, 2))->first();

        if (!$jenisTenant) {
            return redirect()->back()->withErrors(['tenant_masuk_id' => 'Jenis tenant tidak ditemukan.']);
        }

        $hargaSewa = $jenisTenant->harga_sewa;

        $jumlahTagihan = match ($request->periode) {
            'bulanan' => $hargaSewa,
            'mingguan' => $hargaSewa / 4,
            'harian' => $hargaSewa / 30,
            default => $hargaSewa
        };

        $last = Invoice::orderBy('id', 'desc')->first();
        $nomor = $last ? (int)substr($last->kode_invoice, -4) + 1 : 1;
        $kode = 'INV-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        $tanggalJatuhTempo = \Carbon\Carbon::create($request->tahun, $request->bulan, 20);

        Invoice::create([
            'kode_invoice' => $kode,
            'nama_tenant' => $tenant->nama_tenant,
            'kode_tenant' => $tenant->kode_tenant,
            'jumlah_tagihan' => $jumlahTagihan,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            'status' => 'unpaid',
            'periode' => $request->periode,
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ]);

        return redirect()->route('admin.invoice.index')->with('success', 'Invoice berhasil ditambahkan.');
    }

    public function edit(Invoice $invoice)
    {
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        $bulanOptions = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        $tahunOptions = [];
        for ($i = 2025; $i <= 2030; $i++) {
            $tahunOptions[$i] = $i;
        }

        return view('admin.pembayaran.invoice.edit', compact('invoice', 'tenantsAktif', 'bulanOptions', 'tahunOptions'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'periode' => 'required|in:bulanan,mingguan,harian',
            'bulan' => 'required|string|size:2',
            'tahun' => 'required|string|size:4',
            'jumlah_tagihan' => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
            'status' => 'required|in:unpaid,paid,partial,overdue',
        ]);

        $tenant = TenantMasuk::find($request->tenant_masuk_id);

        $invoice->update([
            'tenant_masuk_id' => $request->tenant_masuk_id,
            'nama_tenant' => $tenant->nama_tenant,
            'kode_tenant' => $tenant->kode_tenant,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => $request->status,
            'periode' => $request->periode,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ]);

        return redirect()->route('admin.invoice.index')->with('success', 'Invoice berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('admin.invoice.index')->with('success', 'Invoice berhasil dihapus.');
    }

    public function createAll()
    {
        $tenantMasukIds = \App\Models\TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = \App\Models\TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = \App\Models\TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        $bulanOptions = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        $tahunOptions = [];
        for ($i = 2025; $i <= 2030; $i++) {
            $tahunOptions[$i] = $i;
        }

        return view('admin.pembayaran.invoice.create-all', compact('tenantsAktif', 'bulanOptions', 'tahunOptions'));
    }

    public function storeAll(Request $request)
    {
        $request->validate([
            'periode' => 'required|in:bulanan,mingguan,harian',
            'bulan' => 'required|string|size:2',
            'tahun' => 'required|string|size:4',
        ]);

        $tenantMasukIds = \App\Models\TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = \App\Models\TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();
        $tenantsAktif = \App\Models\TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        $jumlahDibuat = 0;

        foreach ($tenantsAktif as $tenant) {
            $cekInvoice = \App\Models\Invoice::where('kode_tenant', $tenant->kode_tenant)
                ->where('bulan', $request->bulan)
                ->where('tahun', $request->tahun)
                ->first();

            if (!$cekInvoice) {
                $jenisTenant = \App\Models\JenisTenant::where('kode_tenant', substr($tenant->kode_tenant, 0, 2))->first();

                if ($jenisTenant) {
                    $hargaSewa = $jenisTenant->harga_sewa;
                    $jumlahTagihan = match ($request->periode) {
                        'bulanan' => $hargaSewa,
                        'mingguan' => $hargaSewa / 4,
                        'harian' => $hargaSewa / 30,
                        default => $hargaSewa
                    };

                    $last = \App\Models\Invoice::orderBy('id', 'desc')->first();
                    $nomor = $last ? (int)substr($last->kode_invoice, -4) + 1 : 1;
                    $kode = 'INV-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
                    $tanggalJatuhTempo = \Carbon\Carbon::create($request->tahun, $request->bulan, 20);

                    \App\Models\Invoice::create([
                        'kode_invoice' => $kode,
                        'nama_tenant' => $tenant->nama_tenant,
                        'kode_tenant' => $tenant->kode_tenant,
                        'jumlah_tagihan' => $jumlahTagihan,
                        'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                        'status' => 'unpaid',
                        'periode' => $request->periode,
                        'tenant_masuk_id' => $tenant->id,
                        'bulan' => $request->bulan,
                        'tahun' => $request->tahun,
                    ]);

                    $jumlahDibuat++;
                }
            }
        }

        return redirect()->route('admin.invoice.index')->with('success', "Berhasil membuat $jumlahDibuat invoice untuk tenant aktif.");
    }
    public function print($id)
    {
        $invoice = Invoice::findOrFail($id);

        $pdf = Pdf::loadView('admin.pembayaran.invoice.pdf', compact('invoice'));

        // Format nama bulan (Misal: 01 menjadi Januari)
        $namaBulan = \Carbon\Carbon::createFromDate(null, $invoice->bulan)->translatedFormat('F');
        
        // Buat nama file otomatis: Invoice Nama Tenant Periode Bulan Tahun
        $namaFile = "Invoice {$invoice->nama_tenant} Periode {$namaBulan} {$invoice->tahun}";
        
        // Bersihkan karakter yang mungkin invalid untuk nama file (\ / : * ? " < > |)
        $namaFileBersih = str_replace(['\\', '/', ':', '*', '?', '"', '<', '>', '|'], '-', $namaFile);

        // Tampilkan langsung di browser (stream)
        return $pdf->stream($namaFileBersih . '.pdf');
    }

    // METHOD SEND WHATSAPP HARUS DI DALAM CLASS (Sebelum kurung kurawal terakhir)
    public function sendWhatsapp($id)
    {
        $invoice = Invoice::with('tenantMasuk')->findOrFail($id);
        $noHp = $invoice->tenantMasuk->no_whatsapp ?? null;

        if (!$noHp) return back()->with('error', 'Nomor WA tidak ditemukan.');

        // Format HP
        $noHp = preg_replace('/[^0-9]/', '', $noHp);
        if (substr($noHp, 0, 1) == '0') $noHp = '62' . substr($noHp, 1);

        // 1. SIAPKAN FILE (Di folder public/invoices)
        $folderPath = public_path('invoices');
        $fileName = 'INV-' . $invoice->kode_invoice . '.pdf';

        // Buat folder jika belum ada
        if (!file_exists($folderPath)) mkdir($folderPath, 0777, true);

        // Path Fisik (Penting untuk Windows: Pakai Forward Slash /)
        $fullPath = str_replace('\\', '/', $folderPath . '/' . $fileName);

        try {
            // 2. GENERATE PDF BARU
            $pdf = Pdf::loadView('admin.pembayaran.invoice.pdf', compact('invoice'));
            $pdf->save($fullPath);

            // Cek file
            if (!file_exists($fullPath) || filesize($fullPath) == 0) {
                return back()->with('error', 'Gagal membuat file PDF (File kosong).');
            }

            // 3. PERSIAPAN KIRIM KE FONNTE
            $token = 'KVZbHj2jnqk9FBoUGTju';

            // Gunakan Object CURLFile
            $cfile = new \CURLFile($fullPath, 'application/pdf', $fileName);

            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 60,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',

                // --- TRIK JITU AGAR PDF TERKIRIM DI LOCALHOST ---
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => 0,
                // ------------------------------------------------

                CURLOPT_POSTFIELDS => array(
                    'target' => $noHp,
                    'message' => "*Halo {$invoice->nama_tenant},*\n\nTerlampir Invoice tagihan sewa *{$invoice->bulan}/{$invoice->tahun}*.\nTotal: *Rp " . number_format($invoice->jumlah_tagihan,0,',','.') . "*",
                    'file' => $cfile, // Attach File Object
                ),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: $token"
                ),
            ));

            $response = curl_exec($curl);
            $curlError = curl_error($curl);

            // curl_close($curl); <-- SUDAH DIHAPUS BIAR TIDAK WARNING

            // 4. CEK HASIL
            if ($curlError) {
                return back()->with('error', 'Koneksi Gagal (cURL): ' . $curlError);
            }

            $result = json_decode($response, true);

            // Jika Fonnte menolak
            if (isset($result['status']) && $result['status'] == false) {
                return back()->with('error', 'Gagal Kirim (Fonnte): ' . ($result['reason'] ?? 'Unknown'));
            }

            return back()->with('success', 'Berhasil! Pesan dan PDF Invoice telah dikirim.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error Sistem: ' . $e->getMessage());
        }
    }

    public function getWaData(Request $request)
    {
        $request->validate([
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        $invoices = Invoice::with('tenantMasuk')
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->where('status', '!=', 'paid')
            ->get();

        $data = $invoices->map(function($inv) {
            // Tagihan bulan ini yang sudah dibayar (jika ada cicilan)
            $dibayarBulanIni = \App\Models\Pembayaran::where('invoice_id', $inv->id)->sum('jumlah_dibayar');
            $sisaTagihanBulanIni = (float)$inv->jumlah_tagihan - $dibayarBulanIni;

            // Ambil total tunggakan periode lain (unpaid/partial selain invoice ini)
            $tunggakanLainRaw = Invoice::where('tenant_masuk_id', $inv->tenant_masuk_id)
                ->where('id', '!=', $inv->id)
                ->whereIn('status', ['unpaid', 'partial'])
                ->get();

            $totalTunggakanLain = 0;
            foreach($tunggakanLainRaw as $invLain) {
                $pembayaranInvLain = \App\Models\Pembayaran::where('invoice_id', $invLain->id)->sum('jumlah_dibayar');
                $totalTunggakanLain += ($invLain->jumlah_tagihan - $pembayaranInvLain);
            }

            return [
                'id' => $inv->id,
                'tenant_id' => $inv->tenant_masuk_id,
                'nama_tenant' => $inv->nama_tenant,
                'no_whatsapp' => $inv->tenantMasuk->no_whatsapp ?? '-',
                'sisa_tagihan_bulan_ini' => $sisaTagihanBulanIni,
                'total_tunggakan_lain' => $totalTunggakanLain,
                'total_keseluruhan' => $sisaTagihanBulanIni + $totalTunggakanLain,
                'tanggal_jatuh_tempo' => $inv->tanggal_jatuh_tempo->format('d/m/Y'),
            ];
        });

        return response()->json($data);
    }

    public function bulkSendWhatsapp(Request $request)
    {
        $request->validate([
            'bulan' => 'required',
            'tahun' => 'required',
            'jml_hari' => 'required|numeric',
            'jml_minggu' => 'required|numeric',
            'jml_bulan' => 'required|numeric',
        ]);

        $invoices = Invoice::with('tenantMasuk')
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->where('status', '!=', 'paid')
            ->get();

        if ($invoices->isEmpty()) {
            return back()->with('error', 'Tidak ada invoice unpaid untuk periode tersebut.');
        }

        $token = 'KVZbHj2jnqk9FBoUGTju';
        $count = 0;

        foreach ($invoices as $invoice) {
            $noHp = $invoice->tenantMasuk->no_whatsapp ?? null;
            if (!$noHp) continue;

            $noHp = preg_replace('/[^0-9]/', '', $noHp);
            if (substr($noHp, 0, 1) == '0') $noHp = '62' . substr($noHp, 1);

            $periodeName = \Carbon\Carbon::createFromDate(null, $invoice->bulan)->translatedFormat('F');
            $periodeStr = "{$periodeName} {$invoice->tahun}";
            $jatuhTempo = $invoice->tanggal_jatuh_tempo->format('d/m/Y');
            
            $perHari = $invoice->jumlah_tagihan / $request->jml_hari;
            $perMinggu = $invoice->jumlah_tagihan / $request->jml_minggu;
            $perBulan = $invoice->jumlah_tagihan / $request->jml_bulan;

            $message = "Saya mau mengirim invoice periode {$periodeStr} untuk tanggal jatuh tempo adalah {$jatuhTempo} dengan opsi pembayaran per hari Rp " . number_format($perHari, 0, ',', '.') . ", per minggu Rp " . number_format($perMinggu, 0, ',', '.') . " dan per bulan Rp " . number_format($perBulan, 0, ',', '.') . ".";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => 0,
                CURLOPT_POSTFIELDS => array(
                    'target' => $noHp,
                    'message' => $message,
                ),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: $token"
                ),
            ));
            curl_exec($curl);
            curl_close($curl);
            
            $count++;
        }

        return back()->with('success', "Berhasil mengirim {$count} invoice via WhatsApp.");
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return back()->with('error', 'Tidak ada data invoice yang dipilih untuk dihapus.');
        }

        // Hapus data berdasarkan array ID yang dikirim
        try {
            Invoice::whereIn('id', $ids)->delete();
            return back()->with('success', 'Data terpilih berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

} // <--- INI ADALAH PENUTUP CLASS (Wajib ada di paling akhir)
