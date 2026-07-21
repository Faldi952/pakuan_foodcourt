<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\TenantMasuk;
use App\Models\JenisTenant;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceImportController extends Controller
{
    // Helper format tanggal (Diperbaiki agar return null jika format salah)
    private function parseDate($value)
    {
        if (!$value) return null; // Ubah ini jadi null agar bisa divalidasi

        try {
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            $timestamp = strtotime($value);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }

    public function template()
    {
        // ... (Kode template Anda sudah benar, biarkan sama)
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('import_invoice');

        $sheet->fromArray([
            [
                'nama_tenant',
                'periode (bulanan/mingguan/harian)',
                'bulan (01-12)',
                'tahun (YYYY)',
                'jumlah_tagihan (Isi 0 jika ingin auto-hitung)',
                'jatuh_tempo (YYYY-MM-DD)',
                'keterangan'
            ],
            ['Budi Santoso', 'bulanan', '11', '2025', '0', '2025-11-25', 'Tagihan Import Otomatis'],
        ]);

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'template_invoice_lengkap.xlsx';
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName) .'"');
        $writer->save('php://output');
        exit;
    }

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

            unset($rows[0]); // Hapus Header

            DB::beginTransaction();

            $rowIndex = 1; // Header dianggap baris 1, data mulai baris 2
            $importErrors = []; // Array untuk menampung semua error

            // Siapkan data untuk insert massal jika validasi sukses
            $lastInvoice = Invoice::orderBy('id', 'desc')->first();
            $lastNomor = $lastInvoice ? (int)substr($lastInvoice->kode_invoice, -4) : 0;

            // Loop Validasi & Logic
            foreach ($rows as $row) {
                $rowIndex++; // Mulai dari baris 2 (di Excel)

                // Lewati baris kosong
                if (!array_filter($row)) continue;

                // 1. Ambil Data
                $namaTenantInput = trim($row[0] ?? '');
                $periodeInput    = strtolower(trim($row[1] ?? 'bulanan'));
                $bulanInput      = str_pad(trim($row[2] ?? date('m')), 2, '0', STR_PAD_LEFT);
                $tahunInput      = trim($row[3] ?? date('Y'));
                $jumlahInput     = filter_var($row[4] ?? 0, FILTER_SANITIZE_NUMBER_INT);
                // Cek tanggal, jika null berarti format salah/kosong
                $jatuhTempoRaw   = $row[5] ?? null;
                $jatuhTempoInput = $this->parseDate($jatuhTempoRaw);
                $keteranganInput = $row[6] ?? 'Import Excel';

                // --- VALIDASI AWAL ---

                // Cek Nama Tenant Kosong
                if (empty($namaTenantInput)) {
                    $importErrors[] = "Baris $rowIndex: Nama Tenant tidak boleh kosong.";
                    continue; // Skip ke baris berikutnya, jangan diproses
                }

                // Cek Tenant di Database
                $tenant = TenantMasuk::where('nama_tenant', $namaTenantInput)->first();
                if (!$tenant) {
                    $importErrors[] = "Baris $rowIndex: Tenant dengan nama '$namaTenantInput' tidak ditemukan di database.";
                    continue;
                }

                // Cek Format Tanggal (Opsional: Jika wajib diisi)
                if (empty($jatuhTempoInput)) {
                    // Jika Anda ingin tanggal otomatis +7 hari jika kosong/salah,
                    // aktifkan baris di bawah ini dan hapus error message.
                    $jatuhTempoInput = now()->addDays(7)->format('Y-m-d');

                    // Jika ingin STRICT (harus benar), pakai ini:
                    // $importErrors[] = "Baris $rowIndex: Format Tanggal Jatuh Tempo salah atau kosong.";
                    // continue;
                }

                // --- LOGIKA HARGA ---
                $finalTagihan = $jumlahInput;

                if ($finalTagihan <= 0) {
                    $jenisTenant = JenisTenant::where('kode_tenant', substr($tenant->kode_tenant, 0, 2))->first();

                    if ($jenisTenant) {
                        $hargaSewa = $jenisTenant->harga_sewa;
                        $finalTagihan = match ($periodeInput) {
                            'bulanan'  => $hargaSewa,
                            'mingguan' => $hargaSewa / 4,
                            'harian'   => $hargaSewa / 30,
                            default    => $hargaSewa
                        };
                    } else {
                        $importErrors[] = "Baris $rowIndex: Gagal hitung otomatis. Jenis Tenant tidak ditemukan untuk kode " . $tenant->kode_tenant;
                        continue;
                    }
                }

                // Jika sudah ada error sebelumnya, jangan create invoice,
                // tapi loop tetap lanjut untuk cari error di baris lain.
                if (count($importErrors) > 0) continue;

                // --- PROSES CREATE (Hanya dijalankan jika belum ada error sama sekali) ---
                // Catatan: Jika ada 1 error saja di baris 50, maka baris 1-49 pun TIDAK akan di save (Transaction Rollback).

                $lastNomor++;
                $kodeInvoice = 'INV-' . str_pad($lastNomor, 4, '0', STR_PAD_LEFT);

                Invoice::create([
                    'kode_invoice'        => $kodeInvoice,
                    'tenant_masuk_id'     => $tenant->id,
                    'nama_tenant'         => $tenant->nama_tenant,
                    'kode_tenant'         => $tenant->kode_tenant,
                    'jumlah_tagihan'      => $finalTagihan,
                    'tanggal_jatuh_tempo' => $jatuhTempoInput,
                    'status'              => 'unpaid',
                    'periode'             => $periodeInput,
                    'bulan'               => $bulanInput,
                    'tahun'               => $tahunInput,
                    'keterangan'          => $keteranganInput,
                ]);
            }

            // --- CEK FINAL ---
            if (count($importErrors) > 0) {
                DB::rollBack(); // Batalkan semua perubahan jika ada 1 saja error

                // Ubah array error jadi string list HTML
                $errorMessage = "<b>Gagal Import! Perbaiki kesalahan berikut:</b><ul>";
                foreach ($importErrors as $err) {
                    $errorMessage .= "<li>$err</li>";
                }
                $errorMessage .= "</ul>";

                return back()->with('error', $errorMessage);
            }

            DB::commit();
            return back()->with('success', 'Import Invoice Berhasil! Semua data valid dan telah masuk.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
