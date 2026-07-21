<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Invoice;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with('invoice');
        if ($request->filled('search')) {
            $query->where('nama_tenant', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pembayaran', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pembayaran', $request->tahun);
        }
        $pembayarans = $query->latest()->get();
        $availableYears = Pembayaran::selectRaw('YEAR(tanggal_pembayaran) as year')
            ->distinct()->orderBy('year', 'desc')->pluck('year');
        $totalBulan = Pembayaran::whereMonth('tanggal_pembayaran', Carbon::now()->month)
                        ->whereYear('tanggal_pembayaran', Carbon::now()->year)->sum('jumlah_dibayar');
        $totalTahun = Pembayaran::whereYear('tanggal_pembayaran', Carbon::now()->year)->sum('jumlah_dibayar');

        return view('admin.pembayaran.pembayaran.index', compact(
            'pembayarans', 'totalBulan', 'totalTahun', 'availableYears'
        ));
    }

    public function create()
    {
        // 1. Ambil ID tenant yang punya invoice BELUM LUNAS (Status != paid)
        $tenantBerhutangIds = \App\Models\Invoice::where('status', '!=', 'paid')
                                ->pluck('tenant_masuk_id')
                                ->unique()
                                ->toArray();

        // 2. Ambil Data Tenant berdasarkan ID di atas
        // Otomatis: Yang Lunas (tidak ada di list ID) tidak akan terambil
        $tenants = \App\Models\TenantMasuk::whereIn('id', $tenantBerhutangIds)
                    ->orderBy('nama_tenant', 'asc') // Urutkan abjad biar rapi
                    ->get();

        return view('admin.pembayaran.pembayaran.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'jumlah_dibayar' => 'required|numeric|min:1',
            'tanggal_pembayaran' => 'required|date',
            'metode_pembayaran' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // 1. Ambil Data Invoice yang dipilih (Hanya untuk mengambil ID Tenant)
        $selectedInvoice = Invoice::findOrFail($request->invoice_id);
        $tenantId = $selectedInvoice->tenant_masuk_id;

        // ====================================================================
        // LOGIKA SORTING PRIORITAS (TAHUN & BULAN)
        // ====================================================================

        // Ambil SEMUA invoice belum lunas milik tenant ini
        // Kita tidak pakai orderBy di SQL untuk bulan karena formatnya string (Januari, dst)
        $rawInvoices = Invoice::where('tenant_masuk_id', $tenantId)
            ->where('status', '!=', 'paid')
            ->get();

        // Map Bulan Indonesia ke Angka untuk Sorting
        $monthMap = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
            'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];

        // Lakukan Sorting Manual
        // Logic: Bandingkan Tahun dulu. Jika tahun sama, bandingkan Bulan.
        $sortedInvoices = $rawInvoices->sort(function ($a, $b) use ($monthMap) {
            // Cek Tahun
            if ($a->tahun != $b->tahun) {
                return $a->tahun - $b->tahun; // 2024 akan muncul sebelum 2025
            }
            // Cek Bulan
            $valA = $monthMap[$a->bulan] ?? 0;
            $valB = $monthMap[$b->bulan] ?? 0;
            return $valA - $valB; // Maret (3) akan muncul sebelum April (4)
        });

        // Ambil Invoice Paling Tua (Urutan Pertama setelah sort)
        $oldestUnpaid = $sortedInvoices->first();

        // VALIDASI: Cegah user membayar invoice baru jika yang lama belum lunas
        if ($oldestUnpaid && $selectedInvoice->id != $oldestUnpaid->id) {
            return back()
                ->withInput()
                ->withErrors(['invoice_id' => 'Harap lunasi Invoice periode ' . $oldestUnpaid->bulan.' '.$oldestUnpaid->tahun . ' terlebih dahulu (Sistem Berurutan).']);
        }

        // ====================================================================
        // PROSES PEMBAYARAN (MENGGUNAKAN LOOPING INVOICE TERURUT)
        // ====================================================================

        // Upload Bukti (Hanya sekali di awal)
        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $uangSisa = $request->jumlah_dibayar;

        DB::beginTransaction();
        try {
            // Generate Nomor Pembayaran Unik
            $lastPayment = Pembayaran::orderBy('id', 'desc')->lockForUpdate()->first();
            $lastNomor = $lastPayment ? (int)substr($lastPayment->kode_pembayaran, -4) : 0;

            // Loop invoice dari yang terlama ($sortedInvoices)
            foreach ($sortedInvoices as $inv) {
                if ($uangSisa <= 0) break; // Stop jika uang habis

                // Hitung sisa tagihan di invoice ini
                $sudahDibayar = $inv->pembayarans()->sum('jumlah_dibayar');
                $tagihanIni = $inv->jumlah_tagihan - $sudahDibayar;

                // Safety check: jika data kotor (sisa <= 0), anggap lunas & skip
                if ($tagihanIni <= 0) {
                    $inv->update(['status' => 'paid']);
                    continue;
                }

                // Tentukan nominal bayar untuk invoice ini
                $bayar = min($uangSisa, $tagihanIni);

                if ($bayar > 0) {
                    $lastNomor++;
                    $kode = 'BYR-' . str_pad($lastNomor, 4, '0', STR_PAD_LEFT);

                    // Create Pembayaran (Ini akan mentrigger API Whatsapp jika ada Observer)
                    Pembayaran::create([
                        'kode_pembayaran' => $kode,
                        'invoice_id' => $inv->id,
                        'nama_tenant' => $inv->nama_tenant,
                        'kode_tenant' => $inv->kode_tenant,
                        'jumlah_dibayar' => $bayar,
                        'tanggal_pembayaran' => $request->tanggal_pembayaran,
                        'metode_pembayaran' => $request->metode_pembayaran,
                        // Keterangan dinamis: Asli atau Limpahan
                        'keterangan' => ($inv->id == $selectedInvoice->id)
                                        ? $request->keterangan
                                        : "Otomatis dialokasikan dari pembayaran invoice " . $selectedInvoice->bulan . " " . $selectedInvoice->tahun,
                        'bukti_pembayaran_path' => $buktiPath,
                    ]);

                    // Update Status Invoice (Ini akan mentrigger PDF Lunas jika ada Observer)
                    $totalDibayarBaru = $sudahDibayar + $bayar;

                    if ($totalDibayarBaru >= $inv->jumlah_tagihan) {
                        $inv->update(['status' => 'paid']);
                    } else {
                        $inv->update(['status' => 'unpaid']);
                    }

                    $uangSisa -= $bayar;
                }
            }

            DB::commit();

            if ($uangSisa > 0) {
                return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil. Semua tunggakan lunas, terdapat sisa dana: Rp ' . number_format($uangSisa));
            }

            return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil diproses secara berurutan.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getInvoicesByTenant($tenantId)
    {
        // 1. Ambil data mentah (Tanpa sorting SQL yang salah)
        $invoices = Invoice::where('tenant_masuk_id', $tenantId)
            ->where('status', '!=', 'paid')
            ->with('pembayarans')
            ->get();

        // 2. Map Bulan Text ke Angka
        $monthMap = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
            'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];

        // 3. Sorting Manual di PHP (Tahun dulu, baru Bulan)
        $sortedInvoices = $invoices->sort(function ($a, $b) use ($monthMap) {
            if ($a->tahun != $b->tahun) {
                return $a->tahun - $b->tahun;
            }
            $valA = $monthMap[$a->bulan] ?? 0;
            $valB = $monthMap[$b->bulan] ?? 0;
            return $valA - $valB;
        });

        // 4. Format Output JSON untuk Dropdown
        $data = $sortedInvoices->map(function($inv) {
            $sudahDibayar = $inv->pembayarans->sum('jumlah_dibayar');
            $sisaTagihan = $inv->jumlah_tagihan - $sudahDibayar;

            return [
                'id' => $inv->id,
                'kode_invoice' => $inv->kode_invoice,
                'periode' => $inv->bulan . ' ' . $inv->tahun,
                'total_tagihan' => $inv->jumlah_tagihan,
                'sisa_tagihan' => $sisaTagihan,
                // Label menampilkan Periode agar admin sadar mana yang lama
                'label' => $inv->bulan . ' ' . $inv->tahun . ' - Sisa: Rp ' . number_format($sisaTagihan, 0, ',', '.')
            ];
        })->values(); // Reset keys supaya jadi array JSON murni

        return response()->json($data);
    }

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $tenants = TenantMasuk::all();
        $invoices = Invoice::all();
        return view('admin.pembayaran.pembayaran.edit', compact('pembayaran', 'tenants', 'invoices'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'jumlah_dibayar' => 'required|numeric|min:0',
            'tanggal_pembayaran' => 'required|date',
            'metode_pembayaran' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $invoice = Invoice::find($request->invoice_id);

        $buktiPath = $pembayaran->bukti_pembayaran_path;
        if ($request->hasFile('bukti_pembayaran')) {
            if ($pembayaran->bukti_pembayaran_path) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran_path);
            }
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $pembayaran->update([
            'invoice_id' => $request->invoice_id,
            'jumlah_dibayar' => $request->jumlah_dibayar,
            'tanggal_pembayaran' => $request->tanggal_pembayaran,
            'metode_pembayaran' => $request->metode_pembayaran,
            'keterangan' => $request->keterangan,
            'bukti_pembayaran_path' => $buktiPath,
        ]);

        $totalDibayar = $invoice->pembayarans->sum('jumlah_dibayar');
        if ($totalDibayar >= $invoice->jumlah_tagihan) {
            $invoice->update(['status' => 'paid']);
        } else {
            $invoice->update(['status' => 'unpaid']);
        }

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $invoice = $pembayaran->invoice;

        $pembayaran->delete();

        // Hitung ulang status invoice
        $totalDibayarSaatIni = $invoice->pembayarans()->sum('jumlah_dibayar');

        if ($totalDibayarSaatIni < $invoice->jumlah_tagihan) {
            $invoice->update(['status' => 'unpaid']);
        } else {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil dihapus dan status invoice telah diperbarui.');
    }
    /**
     * Menghapus banyak pembayaran sekaligus (Bulk Delete)
     * dan mengupdate status Invoice terkait.
     */
    public function bulkDestroy(Request $request)
    {
        // 1. Decode JSON ID yang dikirim dari view
        $ids = json_decode($request->ids);

        if (!$ids || !is_array($ids) || count($ids) === 0) {
            return redirect()->back()->with('error', 'Tidak ada data yang dipilih.');
        }

        // 2. Ambil Invoice ID yang terdampak SEBELUM menghapus pembayaran
        // Kita butuh ini untuk update status invoice nanti
        $pembayarans = Pembayaran::whereIn('id', $ids)->get();
        $invoiceIdsToCheck = $pembayarans->pluck('invoice_id')->unique();

        // 3. Hapus Pembayaran
        Pembayaran::whereIn('id', $ids)->delete();

        // 4. Update Status Invoice Terkait
        // Logika ini SAMA dengan yang ada di function destroy() satuan Anda
        foreach ($invoiceIdsToCheck as $invoiceId) {
            $invoice = Invoice::find($invoiceId);

            if ($invoice) {
                // Hitung sisa pembayaran setelah penghapusan
                $totalDibayarSaatIni = $invoice->pembayarans()->sum('jumlah_dibayar');

                // Jika kurang dari tagihan, kembalikan ke Unpaid
                if ($totalDibayarSaatIni < $invoice->jumlah_tagihan) {
                    $invoice->update(['status' => 'unpaid']);
                } else {
                    $invoice->update(['status' => 'paid']);
                }
            }
        }

        return redirect()->back()->with('success', count($ids) . ' data pembayaran berhasil dihapus dan status invoice diperbarui.');
    }
    /**
     * Menghapus banyak pembayaran sekaligus (Bulk Delete)
     * dan mengupdate status Invoice terkait.
     */
    public function bulkDelete(Request $request)
    {
        // 1. Ambil array ID dari form
        $ids = $request->ids;

        if (!$ids || count($ids) === 0) {
            return back()->with('error', 'Tidak ada data pembayaran yang dipilih.');
        }

        // 2. Ambil Invoice ID yang terdampak SEBELUM menghapus pembayaran
        // Kita butuh ini untuk update status invoice nanti (Recalculate)
        $pembayarans = Pembayaran::whereIn('id', $ids)->get();
        $invoiceIdsToCheck = $pembayarans->pluck('invoice_id')->unique();

        try {
            DB::beginTransaction();

            // 3. Hapus Pembayaran
            Pembayaran::whereIn('id', $ids)->delete();

            // 4. Update Status Invoice Terkait (Recalculate)
            foreach ($invoiceIdsToCheck as $invoiceId) {
                $invoice = Invoice::find($invoiceId);

                if ($invoice) {
                    // Hitung ulang total yang sudah dibayar (setelah penghapusan)
                    $totalDibayarSaatIni = $invoice->pembayarans()->sum('jumlah_dibayar');

                    // Cek selisih (Gunakan toleransi kecil untuk floating point)
                    if ($totalDibayarSaatIni >= ($invoice->jumlah_tagihan - 1)) {
                        $invoice->update(['status' => 'paid']);
                    } else {
                        $invoice->update(['status' => 'unpaid']);
                    }
                }
            }

            DB::commit();
            return back()->with('success', count($ids) . ' data pembayaran berhasil dihapus dan status invoice diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    // ... method bulkDelete dan lainnya ...

    // ==========================================================
    // PASTIIN FUNGSI INI ADA DI DALAM KURUNG KURAWAL CLASS UTAMA
    // ==========================================================

    public function print($id)
    {
        $pembayaran = \App\Models\Pembayaran::with(['invoice', 'invoice.tenantMasuk'])->findOrFail($id);

        // 1. Ambil Text Terbilang
        $terbilang = $this->terbilang($pembayaran->jumlah_dibayar);

        // 2. LOGIKA MENGAMBIL TUNGGAKAN (SISA HUTANG)
        $tenantId = $pembayaran->invoice->tenant_masuk_id;

        // Ambil semua invoice milik tenant ini yang statusnya BELUM PAID
        $rawInvoices = \App\Models\Invoice::where('tenant_masuk_id', $tenantId)
                        ->where('status', '!=', 'paid')
                        ->get();

        $listTunggakan = [];
        $totalTunggakan = 0;

        foreach ($rawInvoices as $inv) {
            $sudahDibayar = $inv->pembayarans->sum('jumlah_dibayar');
            $sisa = $inv->jumlah_tagihan - $sudahDibayar;

            if ($sisa > 100) { // Toleransi koma
                $listTunggakan[] = [
                    'periode' => $inv->bulan . ' ' . $inv->tahun,
                    'sisa' => $sisa,
                    'tahun' => $inv->tahun,
                    'bulan_num' => $this->getMonthNumber($inv->bulan)
                ];
                $totalTunggakan += $sisa;
            }
        }

        // 3. Sorting Invoice
        usort($listTunggakan, function ($a, $b) {
            if ($a['tahun'] != $b['tahun']) {
                return $a['tahun'] - $b['tahun'];
            }
            return $a['bulan_num'] - $b['bulan_num'];
        });

        // 4. Kirim ke PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pembayaran.pembayaran.pdf', compact('pembayaran', 'terbilang', 'listTunggakan', 'totalTunggakan'));

        // Buat nama file otomatis: Kuitansi Nama Tenant Pembayaran Kode
        $namaFile = "Kwintansi {$pembayaran->nama_tenant} Pembayaran {$pembayaran->kode_pembayaran}";
        
        // Bersihkan karakter yang mungkin invalid untuk nama file
        $namaFileBersih = str_replace(['\\', '/', ':', '*', '?', '"', '<', '>', '|'], '-', $namaFile);

        return $pdf->stream($namaFileBersih . '.pdf');
    }

    // --- FUNGSI HELPER 1: TERBILANG (Harus ada di sini) ---
    private function terbilang($nilai) {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        if ($nilai < 12) {
            $temp = " ". $huruf[$nilai];
        } else if ($nilai < 20) {
            $temp = $this->terbilang($nilai - 10). " belas";
        } else if ($nilai < 100) {
            $temp = $this->terbilang($nilai/10)." puluh". $this->terbilang($nilai % 10);
        } else if ($nilai < 200) {
            $temp = " seratus" . $this->terbilang($nilai - 100);
        } else if ($nilai < 1000) {
            $temp = $this->terbilang($nilai/100) . " ratus" . $this->terbilang($nilai % 100);
        } else if ($nilai < 2000) {
            $temp = " seribu" . $this->terbilang($nilai - 1000);
        } else if ($nilai < 1000000) {
            $temp = $this->terbilang($nilai/1000) . " ribu" . $this->terbilang($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $temp = $this->terbilang($nilai/1000000) . " juta" . $this->terbilang($nilai % 1000000);
        }
        return $temp;
    }

    // --- FUNGSI HELPER 2: GET MONTH NUMBER ---
    private function getMonthNumber($bulanName) {
        $months = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
            'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
            'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];
        return $months[$bulanName] ?? 0;
    }

}
