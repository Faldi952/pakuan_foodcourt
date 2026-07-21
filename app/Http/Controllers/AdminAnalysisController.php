<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\TenantMasuk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminAnalysisController extends Controller
{
    public function paymentTrend(Request $request)
    {
        // 1. FILTER CONFIG
        $currentYear = (int)date('Y');
        $startYear = $request->input('start_year', $currentYear);
        $endYear   = $request->input('end_year', $currentYear);
        $tenantId  = $request->input('tenant_id');

        if ($startYear > $endYear) $endYear = $startYear;
        $availableYears = range(2023, $currentYear + 2);

        $tenants = TenantMasuk::select('id', 'nama_tenant', 'kode_tenant')->orderBy('nama_tenant', 'asc')->get();

        // Nama Tenant Terpilih
        $selectedTenantName = "Semua Tenant (Global)";
        if ($tenantId) {
            $t = TenantMasuk::find($tenantId);
            if($t) $selectedTenantName = $t->nama_tenant;
        }

        // =================================================================
        // BAGIAN 1: GRAFIK TREN WAKTU (Logika Lama - Dipertahankan)
        // =================================================================

        // ... (Logika Hitung Saldo Awal Global/Specific sama seperti sebelumnya) ...
        // Agar kodingan tidak kepanjangan, saya singkat bagian ini karena logicnya SAMA PERSIS
        // dengan jawaban sebelumnya. Fokus kita ada di BAGIAN 2 di bawah.

        // --- RE-CAP LOGIC SINGKAT UTK GRAFIK ATAS ---
        $qInvLalu = Invoice::where('tahun', '<', $startYear);
        if ($tenantId) $qInvLalu->where('tenant_masuk_id', $tenantId);
        $totalTagihanLalu = $qInvLalu->sum('jumlah_tagihan');

        $qBayarLalu = Pembayaran::query();
        if ($tenantId) $qBayarLalu->whereHas('invoice', function($q) use ($tenantId) { $q->where('tenant_masuk_id', $tenantId); });
        $totalBayarLalu = $qBayarLalu->whereYear('tanggal_pembayaran', '<', $startYear)->sum('jumlah_dibayar');

        $saldoPiutangBerjalan = $totalTagihanLalu - $totalBayarLalu;

        $labels = []; $invoiceData = []; $paymentData = []; $piutangData = [];
        $sumTagihanPeriode = 0; $sumBayarPeriode = 0;
        $monthMap = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];

        for ($y = $startYear; $y <= $endYear; $y++) {
            for ($m = 1; $m <= 12; $m++) {
                $labels[] = Carbon::createFromDate($y, $m, 1)->translatedFormat('M y');
                $bulanAngka = str_pad($m, 2, '0', STR_PAD_LEFT);
                $bulanNama  = $monthMap[$m];

                $qInv = Invoice::where('tahun', (string)$y)->where(function($q) use ($bulanAngka, $bulanNama) { $q->where('bulan', $bulanAngka)->orWhere('bulan', $bulanNama); });
                if ($tenantId) $qInv->where('tenant_masuk_id', $tenantId);
                $tagihan = $qInv->sum('jumlah_tagihan');

                $qBayar = Pembayaran::whereMonth('tanggal_pembayaran', $m)->whereYear('tanggal_pembayaran', $y);
                if ($tenantId) $qBayar->whereHas('invoice', function($q) use ($tenantId) { $q->where('tenant_masuk_id', $tenantId); });
                $bayar = $qBayar->sum('jumlah_dibayar');

                $saldoPiutangBerjalan = ($saldoPiutangBerjalan + $tagihan) - $bayar;
                $invoiceData[] = $tagihan; $paymentData[] = $bayar; $piutangData[] = $saldoPiutangBerjalan < 0 ? 0 : $saldoPiutangBerjalan;
                $sumTagihanPeriode += $tagihan; $sumBayarPeriode += $bayar;
            }
        }
        $persentaseBayar = $sumTagihanPeriode > 0 ? round(($sumBayarPeriode / $sumTagihanPeriode) * 100, 1) : 0;
        $sisaPiutangTerakhir = end($piutangData);


        // =================================================================
        // BAGIAN 2: RANKING PER TENANT (FITUR BARU)
        // =================================================================

        $rankingData = [];

        // Hanya hitung ranking jika mode GLOBAL (tidak pilih tenant spesifik)
        if (!$tenantId) {
            foreach ($tenants as $t) {
                // 1. Hitung Saldo Awal per Tenant (Hutang masa lalu)
                $hutangLalu = Invoice::where('tenant_masuk_id', $t->id)->where('tahun', '<', $startYear)->sum('jumlah_tagihan')
                              - Pembayaran::whereHas('invoice', function($q) use ($t) { $q->where('tenant_masuk_id', $t->id); })->whereYear('tanggal_pembayaran', '<', $startYear)->sum('jumlah_dibayar');

                // 2. Hitung Transaksi Periode Ini
                $tagihanBaru = Invoice::where('tenant_masuk_id', $t->id)
                                ->whereBetween('tahun', [$startYear, $endYear])
                                ->sum('jumlah_tagihan');

                $bayarBaru   = Pembayaran::whereHas('invoice', function($q) use ($t) { $q->where('tenant_masuk_id', $t->id); })
                                ->whereBetween(\DB::raw('YEAR(tanggal_pembayaran)'), [$startYear, $endYear])
                                ->sum('jumlah_dibayar');

                // 3. Sisa Hutang Akhir
                $sisaHutang = ($hutangLalu + $tagihanBaru) - $bayarBaru;
                if ($sisaHutang < 0) $sisaHutang = 0; // Abaikan kelebihan bayar

                $rankingData[] = [
                    'nama' => $t->nama_tenant,
                    'tagihan' => $tagihanBaru,
                    'bayar' => $bayarBaru,
                    'sisa_hutang' => $sisaHutang,
                    'persen' => $tagihanBaru > 0 ? round(($bayarBaru/$tagihanBaru)*100) : 0
                ];
            }

            // Urutkan dari Hutang Terbesar (Desc)
            usort($rankingData, function ($a, $b) {
                return $b['sisa_hutang'] <=> $a['sisa_hutang'];
            });
        }

        // Ambil Top 10 Penunggak untuk Grafik
        $topTenants = array_slice($rankingData, 0, 10);
        $topLabels = array_column($topTenants, 'nama');
        $topDebt   = array_column($topTenants, 'sisa_hutang');

        return view('admin.analysis.payment-trend', compact(
            'labels', 'invoiceData', 'paymentData', 'piutangData',
            'startYear', 'endYear', 'availableYears', 'tenants', 'tenantId', 'selectedTenantName',
            'sumTagihanPeriode', 'sumBayarPeriode', 'sisaPiutangTerakhir', 'persentaseBayar',
            'rankingData', 'topLabels', 'topDebt' // Kirim Data Ranking
        ));
    }
}
