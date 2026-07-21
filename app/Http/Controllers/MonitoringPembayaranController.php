<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use Illuminate\Http\Request;
use App\Models\ReminderHistory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\Auth; // <--- WAJIB DITAMBAHKAN

class MonitoringPembayaranController extends Controller
{
    /**
     * Helper: Ambil Data agar bisa dipakai View & Export
     */
    private function getDataMonitoring($tahun)
    {
        // 1. Ambil ID tenant yang sudah keluar
    $tenantKeluarIds = TenantKeluar::pluck('tenant_masuk_id')->toArray();
        $semuaTenants = TenantMasuk::all();
        $monitorings = [];

        foreach ($semuaTenants as $tenant) {
            $isKeluar = in_array($tenant->id, $tenantKeluarIds);

            // ... (kode hitung sisa invoice TETAP SAMA, jangan diubah) ...
            // (Copy paste logika hitung invoice lama & invoice tahun ini dari kode Anda sebelumnya)
            // Agar singkat, saya skip bagian hitung-hitungannya di sini karena sudah benar.

            // --- LOGIKA HITUNG START (PASTIKAN KODE HITUNG ANDA ADA DI SINI) ---
            $invoicesLalu = Invoice::where('tenant_masuk_id', $tenant->id)->where('tahun', '<', $tahun)->with('pembayarans')->get();
            $sisaTahunLalu = 0;
            foreach($invoicesLalu as $invLalu) {
                $sisaTahunLalu += ($invLalu->jumlah_tagihan - $invLalu->pembayarans->sum('jumlah_dibayar'));
            }

            $invoices = Invoice::where('tenant_masuk_id', $tenant->id)->where('tahun', $tahun)->get();
            $dataPerBulan = [];
            $totalSisa = $sisaTahunLalu;
            foreach ($invoices as $invoice) {
                $keyBulan = str_pad($invoice->bulan, 2, '0', STR_PAD_LEFT) . '/' . $invoice->tahun;
                $sisa = $invoice->jumlah_tagihan - $invoice->pembayarans->sum('jumlah_dibayar');
                $dataPerBulan[$keyBulan] = ['sisa' => $sisa];
                $totalSisa += $sisa;
            }
            // --- LOGIKA HITUNG END ---

            // === [BARU] AMBIL HISTORY TERAKHIR ===
            $lastHistory = ReminderHistory::where('tenant_masuk_id', $tenant->id)
                            ->latest('sent_at')
                            ->first();

            $monitorings[] = [
                'id'              => $tenant->id,
                'no_whatsapp'     => $tenant->no_whatsapp,
                'kode_tenant'     => $tenant->kode_tenant,
                'nama_tenant'     => $tenant->nama_tenant,
                'status_tenant'   => $isKeluar ? 'keluar' : 'aktif',
                'sisa_tahun_lalu' => $sisaTahunLalu,
                'data_bulan'      => $dataPerBulan,
                'total_sisa'      => $totalSisa,
                // DATA BARU DIKIRIM KE VIEW:
                'last_sent'       => $lastHistory ? $lastHistory->sent_at : null,
            ];
        }

        return $monitorings;
    }

    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $monitorings = $this->getDataMonitoring($tahun);

        return view('admin.pembayaran.monitoring-pembayaran.index', compact('monitorings', 'tahun'));
    }

    /**
     * EXPORT EXCEL
     */
    public function export(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $search = $request->input('search');

        $data = $this->getDataMonitoring($tahun);
        $collection = collect($data);

        if ($search) {
            $collection = $collection->filter(function ($item) use ($search) {
                return stripos($item['nama_tenant'], $search) !== false ||
                       stripos($item['kode_tenant'], $search) !== false;
            });
        }

        $sortedData = $collection->sortBy(function ($item) {
            return ($item['status_tenant'] === 'keluar') ? 1 : 0;
        });

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Monitoring ' . $tahun);

        // Header
        $headers = [
            'No', 'Nama Tenant', 'Kode Tenant', 'Status',
            'Sisa Thn Lalu',
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
            'Total Tunggakan'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Isi Data
        $row = 2;
        $no = 1;

        foreach ($sortedData as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['nama_tenant']);
            $sheet->setCellValue('C' . $row, $item['kode_tenant']);
            $sheet->setCellValue('D' . $row, ucfirst($item['status_tenant']));

            $sheet->setCellValue('E' . $row, $item['sisa_tahun_lalu']);
            $sheet->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');

            $colBulan = 'F';
            for ($i = 1; $i <= 12; $i++) {
                $key = str_pad($i, 2, '0', STR_PAD_LEFT) . '/' . $tahun;
                $sisa = $item['data_bulan'][$key]['sisa'] ?? 0;

                $sheet->setCellValue($colBulan . $row, $sisa);
                $sheet->getStyle($colBulan . $row)->getNumberFormat()->setFormatCode('#,##0');

                $colBulan++;
            }

            $sheet->setCellValue($colBulan . $row, $item['total_sisa']);
            $sheet->getStyle($colBulan . $row)->getNumberFormat()->setFormatCode('#,##0');

            $row++;
        }

        foreach (range('A', 'R') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFE0E0E0'],
            ],
        ];
        $sheet->getStyle('A1:R1')->applyFromArray($headerStyle);

        $fileName = 'monitoring_pembayaran_' . $tahun . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName) .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * HALAMAN REMINDER PIUTANG (Menu Baru)
     */
    public function reminderPage(Request $request)
    {
        $tahun = date('Y');

        // Ambil data monitoring (sekarang sudah ada no_whatsapp nya)
        $semuaData = $this->getDataMonitoring($tahun);

        // Filter: Hanya ambil yang punya tunggakan (total_sisa > 0)
        $dataBelumLunas = array_filter($semuaData, function($item) {
            return $item['total_sisa'] > 0;
        });

        return view('admin.pembayaran.monitoring-pembayaran.reminder', [
            'monitorings' => $dataBelumLunas,
            'tahun' => $tahun
        ]);
    }
    public function storeReminderHistory(Request $request)
    {
        $request->validate(['tenant_id' => 'required']);

        ReminderHistory::create([
            'tenant_masuk_id' => $request->tenant_id,
            'user_id' => Auth::id(), // Rekam siapa adminnya
            'sent_at' => now(),
        ]);

        return response()->json(['status' => 'success']);
    }
}
