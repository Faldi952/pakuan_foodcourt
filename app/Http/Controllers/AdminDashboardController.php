<?php

namespace App\Http\Controllers;

use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use App\Models\Pembayaran;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $defaultStart = 2024;
        $currentYear = (int)date('Y');
        // Ubah defaultEnd agar tidak melebihi tahun saat ini jika prediksi dihapus
        $defaultEnd  = $currentYear;

        $startYear = $request->input('start_year', $defaultStart);
        $endYear   = $request->input('end_year', $defaultEnd);

        // Pastikan startYear tidak lebih besar dari endYear, dan endYear tidak di masa depan
        if ($startYear > $endYear) {
            $endYear = $startYear;
        }
        if ($endYear > $currentYear) { // Jika endYear melebihi tahun sekarang, set ke tahun sekarang
            $endYear = $currentYear;
        }
        $availableYears = range(2023, $currentYear); // Hanya tahun historis dan tahun berjalan

        // --- 1. Data untuk Stat Cards (Total Kapasitas, Aktif, Kosong) ---
        $jenisTenants = JenisTenant::all();
        $totalKapasitas = 0; // Inisialisasi total kapasitas
        $allPossibleTenantCodes = collect(); // Koleksi untuk menyimpan semua kemungkinan kode unit tenant

        foreach ($jenisTenants as $jenis) {
            $totalKapasitas += $jenis->jumlah_tenant; // Hitung total kapasitas dari semua JenisTenant
            for ($i = 1; $i <= $jenis->jumlah_tenant; $i++) {
                $kode = $jenis->kode_tenant . ' ' . str_pad($i, 2, '0', STR_PAD_LEFT);
                $allPossibleTenantCodes->push($kode); // Tambahkan semua kemungkinan kode unit
            }
        }

        // Ambil semua tenant masuk beserta relasi keluar mereka
        $tenantMasuksWithKeluar = TenantMasuk::with('tenantKeluar')->get();

        // Hitung tenant aktif saat ini
        $totalTenantAktif = 0;
        $now = Carbon::now();

        foreach ($tenantMasuksWithKeluar as $tm) {
            if ($allPossibleTenantCodes->contains($tm->kode_tenant)) {
                $tanggalSewa = Carbon::parse($tm->tanggal_sewa)->startOfDay();
                $tanggalKeluar = $tm->tenantKeluar ? Carbon::parse($tm->tenantKeluar->tanggal_keluar)->endOfDay() : null;

                // Tenant aktif jika tanggal sewa sudah lewat/hari ini DAN
                // (belum ada tanggal keluar ATAU tanggal keluar masih di masa depan/hari ini)
                if ($tanggalSewa->lessThanOrEqualTo($now) && (!$tanggalKeluar || $tanggalKeluar->greaterThanOrEqualTo($now))) {
                    $totalTenantAktif++;
                }
            }
        }
        $totalTenantNonAktif = $totalKapasitas - $totalTenantAktif;

        // --- 2. Data untuk Charts ---
        $labels = [];
        $paymentData = []; $invoiceData = []; $piutangData = [];
        $tenantMasukData = []; $tenantKeluarData = [];
        $tenantOccupiedData = []; // Data untuk jumlah tenant terisi per bulan

        $financialByType = [];
        $saldoPiutangPerJenis = []; // Saldo berjalan per jenis

        foreach ($jenisTenants as $jt) {
            $financialByType[$jt->jenis_tenant] = ['payments' => [], 'invoices' => [], 'piutang' => []];
            // Hitung saldo awal piutang per jenis sebelum periode filter
            $tagihanLalu = Invoice::where('tahun', '<', $startYear)->where('kode_tenant', 'like', $jt->kode_tenant . ' %')->sum('jumlah_tagihan');
            $bayarLalu = Pembayaran::whereYear('tanggal_pembayaran', '<', $startYear)->where('kode_tenant', 'like', $jt->kode_tenant . ' %')->sum('jumlah_dibayar');
            $saldoPiutangPerJenis[$jt->jenis_tenant] = $tagihanLalu - $bayarLalu;
        }

        // Hitung saldo awal piutang global sebelum periode filter
        $totalTagihanLalu = Invoice::where('tahun', '<', $startYear)->sum('jumlah_tagihan');
        $totalBayarLalu = Pembayaran::whereYear('tanggal_pembayaran', '<', $startYear)->sum('jumlah_dibayar');
        $saldoPiutangGlobal = $totalTagihanLalu - $totalBayarLalu;

        // Map bulan angka ke nama bulan
        $monthMap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        for ($y = $startYear; $y <= $endYear; $y++) {
            $monthLimit = ($y == $currentYear) ? $now->month : 12; // Hanya sampai bulan saat ini jika tahun berjalan
            for ($m = 1; $m <= $monthLimit; $m++) {
                $dateObj = Carbon::createFromDate($y, $m, 1);
                $labels[] = $dateObj->translatedFormat('M Y'); // Format 'Jan 2024'
                $bulanAngka = str_pad($m, 2, '0', STR_PAD_LEFT);
                $bulanNama = $monthMap[$m];

                // Data Masuk & Keluar (Event)
                $tenantMasukData[] = TenantMasuk::whereMonth('tanggal_sewa', $m)->whereYear('tanggal_sewa', $y)->count();
                $tenantKeluarData[] = TenantKeluar::whereMonth('tanggal_keluar', $m)->whereYear('tanggal_keluar', $y)->count();

                // Data Tenant Terisi per Bulan
                $occupiedCountForMonth = 0;
                $monthStartCarbon = Carbon::create($y, $m, 1)->startOfMonth();
                $monthEndCarbon = $monthStartCarbon->copy()->endOfMonth();

                foreach ($tenantMasuksWithKeluar as $tm) {
                    $tanggalSewa = Carbon::parse($tm->tanggal_sewa)->startOfDay();
                    $tanggalKeluar = $tm->tenantKeluar ? Carbon::parse($tm->tenantKeluar->tanggal_keluar)->endOfDay() : null;

                    // Tenant dianggap terisi di bulan ini jika:
                    // 1. Tanggal sewa adalah sebelum atau di dalam bulan ini DAN
                    // 2. (Belum ada tanggal keluar ATAU tanggal keluar adalah setelah atau di dalam bulan ini)
                    if ($tanggalSewa->lessThanOrEqualTo($monthEndCarbon) &&
                        (!$tanggalKeluar || $tanggalKeluar->greaterThanOrEqualTo($monthStartCarbon))
                    ) {
                        if ($allPossibleTenantCodes->contains($tm->kode_tenant)) {
                           $occupiedCountForMonth++;
                        }
                    }
                }
                $tenantOccupiedData[] = $occupiedCountForMonth;

                // Data Keuangan Global
                $bayarGlobal = Pembayaran::whereMonth('tanggal_pembayaran', $m)->whereYear('tanggal_pembayaran', $y)->sum('jumlah_dibayar');
                $tagihanGlobal = Invoice::where('tahun', (string)$y)
                                        ->where(function($q) use ($bulanAngka, $bulanNama) {
                                            $q->where('bulan', $bulanAngka)
                                              ->orWhere('bulan', $bulanNama);
                                        })->sum('jumlah_tagihan');

                $saldoPiutangGlobal = ($saldoPiutangGlobal + $tagihanGlobal) - $bayarGlobal;
                $piutangData[] = $saldoPiutangGlobal < 0 ? 0 : $saldoPiutangGlobal;
                $paymentData[] = $bayarGlobal;
                $invoiceData[] = $tagihanGlobal; // Simpan tagihan global untuk chart

                // Data Keuangan per Jenis Tenant
                foreach ($jenisTenants as $jt) {
                    $bayarT = Pembayaran::where('kode_tenant', 'like', $jt->kode_tenant . ' %')
                                        ->whereMonth('tanggal_pembayaran', $m)
                                        ->whereYear('tanggal_pembayaran', $y)->sum('jumlah_dibayar');
                    $tagihanT = Invoice::where('kode_tenant', 'like', $jt->kode_tenant . ' %')
                                        ->where('tahun', (string)$y)
                                        ->where(function($q) use ($bulanAngka, $bulanNama) {
                                            $q->where('bulan', $bulanAngka)
                                              ->orWhere('bulan', $bulanNama);
                                        })->sum('jumlah_tagihan');

                    $saldoPiutangPerJenis[$jt->jenis_tenant] = ($saldoPiutangPerJenis[$jt->jenis_tenant] + $tagihanT) - $bayarT;
                    $financialByType[$jt->jenis_tenant]['payments'][] = $bayarT;
                    $financialByType[$jt->jenis_tenant]['invoices'][] = $tagihanT; // Simpan tagihan per jenis
                    $financialByType[$jt->jenis_tenant]['piutang'][] = $saldoPiutangPerJenis[$jt->jenis_tenant] < 0 ? 0 : $saldoPiutangPerJenis[$jt->jenis_tenant];
                }
            }
        }

        // originalDataCount tidak relevan lagi tanpa prediksi
        // Namun, jika ada chart yang menggunakan `segment` untuk garis putus-putus,
        // kita bisa set ini ke count($labels) agar tidak ada garis putus-putus
        $originalDataCount = count($labels);

        return view('admin.dashboard', compact(
            'totalKapasitas',
            'totalTenantAktif',
            'totalTenantNonAktif',
            'labels',
            'paymentData',
            'invoiceData',
            'piutangData',
            'tenantMasukData',
            'tenantKeluarData',
            'tenantOccupiedData',
            'startYear',
            'endYear',
            'availableYears',
            'jenisTenants',
            'financialByType',
            'originalDataCount' // Tetap kirim ini, set nilainya ke total count
        ));
    }
}
