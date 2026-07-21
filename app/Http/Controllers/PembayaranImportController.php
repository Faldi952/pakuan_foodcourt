<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Invoice;
use App\Models\TenantMasuk;

// Library Excel Native (Sama seperti TenantImport Anda)
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranImportController extends Controller
{
    // Helper untuk menangani format tanggal Excel
    private function parseDate($value)
    {
        if (!$value) return now();

        try {
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            $timestamp = strtotime($value);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
        } catch (\Exception $e) {
            return now();
        }
        return now();
    }

    // 1. Download Template Excel
    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('import_pembayaran');

        // Header Columns
        $sheet->fromArray([
            ['nama_tenant', 'jumlah_dibayar', 'tanggal_pembayaran', 'metode_pembayaran', 'keterangan'],
            ['Budi Santoso', '500000', '2023-12-01', 'Transfer', 'Contoh Pembayaran'], // Contoh Data
        ]);

        // Auto width
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'template_pembayaran.xlsx';
        $writer = new Xlsx($spreadsheet);

        // Download langsung
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName) .'"');
        $writer->save('php://output');
        exit;
    }

    // 2. Proses Import
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');

        try {
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            // Hapus Header
            unset($rows[0]);

            DB::beginTransaction();

            $rowIndex = 1; // Tracking baris Excel untuk pesan error

            foreach ($rows as $row) {
                $rowIndex++;

                // Lewati baris kosong
                if (!array_filter($row)) continue;

                // Ambil Data dari Excel
                $namaTenantInput = trim($row[0] ?? '');
                $jumlahInput     = filter_var($row[1] ?? 0, FILTER_SANITIZE_NUMBER_INT);
                $tanggalInput    = $this->parseDate($row[2] ?? null);
                $metodeInput     = $row[3] ?? 'Transfer';
                $keteranganInput = $row[4] ?? 'Import Excel';

                // Validasi dasar per baris
                if (empty($namaTenantInput) || $jumlahInput <= 0) {
                    continue;
                }

                // 1. Cari Tenant berdasarkan Nama
                $tenant = TenantMasuk::where('nama_tenant', $namaTenantInput)->first();

                if (!$tenant) {
                    DB::rollBack();
                    return back()->with('error', "Error Baris ke-$rowIndex: Tenant dengan nama '$namaTenantInput' tidak ditemukan di database. Pastikan ejaan sama persis.");
                }

                // 2. LOGIKA AUTO ROLLOVER (Bayar Invoice Terlama)
                $uangSisa = $jumlahInput;

                // Ambil invoice unpaid urut dari yang terlama
                $unpaidInvoices = Invoice::where('tenant_masuk_id', $tenant->id)
                    ->where('status', '!=', 'paid')
                    ->orderBy('created_at', 'asc')
                    ->get();

                if ($unpaidInvoices->isEmpty()) {
                    // Jika tidak ada tagihan, kita skip dulu (atau bisa dibuat logic deposit nanti)
                    continue;
                }

                // Persiapan Nomor Pembayaran
                $lastPayment = Pembayaran::orderBy('id', 'desc')->first();
                $lastNomor = $lastPayment ? (int)substr($lastPayment->kode_pembayaran, -4) : 0;

                foreach ($unpaidInvoices as $inv) {
                    if ($uangSisa <= 0) break;

                    $sudahDibayar = $inv->pembayarans()->sum('jumlah_dibayar');
                    $tagihanIni   = $inv->jumlah_tagihan - $sudahDibayar;

                    // Bayar sebesar tagihan atau sisa uang
                    $bayar = min($uangSisa, $tagihanIni);

                    if ($bayar > 0) {
                        $lastNomor++;
                        $kode = 'BYR-' . str_pad($lastNomor, 4, '0', STR_PAD_LEFT);

                        Pembayaran::create([
                            'kode_pembayaran'    => $kode,
                            'invoice_id'         => $inv->id,
                            'nama_tenant'        => $inv->nama_tenant,
                            'kode_tenant'        => $inv->kode_tenant,
                            'jumlah_dibayar'     => $bayar,
                            'tanggal_pembayaran' => $tanggalInput,
                            'metode_pembayaran'  => $metodeInput,
                            'keterangan'         => $keteranganInput,
                            'bukti_pembayaran_path' => null,
                        ]);

                        // Update Status Invoice
                        $totalDibayarBaru = $sudahDibayar + $bayar;
                        if ($totalDibayarBaru >= $inv->jumlah_tagihan) {
                            $inv->update(['status' => 'paid']);
                        } else {
                            $inv->update(['status' => 'unpaid']);
                        }

                        $uangSisa -= $bayar;
                    }
                }
            }

            DB::commit();
            return back()->with('success', 'Import Berhasil! Pembayaran telah dialokasikan ke invoice tenant masing-masing.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
