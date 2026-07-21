<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\BarangTenant;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TenantImportController extends Controller
{
    private function parseDate($value)
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        $timestamp = strtotime($value);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }

        return null;
    }

    public function template()
    {
        $spreadsheet = new Spreadsheet();

        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('tenant_masuk');
        $sheet1->fromArray([
            ['nama_pemilik', 'no_whatsapp', 'ktp_path', 'nama_tenant', 'kode_tenant', 'tanggal_sewa', 'foto_tenant_path'],
        ]);

        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('menu_tenant');
        $sheet2->fromArray([
            ['kode_tenant', 'nama_menu', 'jenis_menu', 'kategori_menu', 'foto_menu_path'],
        ]);

        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('barang_tenant');
        $sheet3->fromArray([
            ['kode_tenant', 'nama_barang', 'jumlah_barang', 'listrik'],
        ]);

        $filePath = storage_path('template_import_tenant.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());

        // =========================
        // 1. IMPORT TENANT MASUK
        // =========================
        $sheetTenant = $spreadsheet->getSheetByName('tenant_masuk');
        $tenantRows = $sheetTenant->toArray();
        unset($tenantRows[0]);

        $tenantMap = [];
        $rowIndex = 1; // untuk melacak baris Excel

        foreach ($tenantRows as $row) {
            $rowIndex++;

            if (!array_filter($row)) continue;

            // VALIDASI WAJIB
            $required = [
                'nama_pemilik' => $row[0],
                'no_whatsapp'  => $row[1],
                'nama_tenant'  => $row[3],
                'kode_tenant'  => $row[4],
                'tanggal_sewa' => $row[5],
            ];

            foreach ($required as $field => $value) {
                if (empty($value)) {
                    return back()->with('error', "Kolom '$field' wajib diisi pada baris Excel ke-$rowIndex.");
                }
            }

            // Buat tenant
            $tenant = TenantMasuk::create([
                'nama_pemilik'      => $row[0],
                'no_whatsapp'       => $row[1],
                'ktp_path'          => $row[2] ?: null,
                'nama_tenant'       => $row[3],
                'kode_tenant'       => $row[4],
                'tanggal_sewa'      => $this->parseDate($row[5]),
                'foto_tenant_path'  => $row[6] ?: null,
            ]);

            $tenantMap[$row[4]] = $tenant->id;
        }

        // =========================
        // 2. IMPORT MENU TENANT
        // =========================
        $sheetMenu = $spreadsheet->getSheetByName('menu_tenant');
        $menuRows = $sheetMenu->toArray();
        unset($menuRows[0]);

        $rowIndex = 1;

        foreach ($menuRows as $row) {
            $rowIndex++;

            if (!array_filter($row)) continue;

            if (!isset($tenantMap[$row[0]])) {
                return back()->with('error', "Kode Tenant '{$row[0]}' pada sheet MENU tidak ditemukan di sheet TENANT MASUK. Cek baris ke-$rowIndex.");
            }

            MenuTenant::create([
                'tenant_masuk_id' => $tenantMap[$row[0]],
                'nama_menu'       => $row[1],
                'jenis_menu'      => $row[2],
                'kategori_menu'   => $row[3],
                'foto_menu_path'  => $row[4] ?: null,
            ]);
        }

        // =========================
        // 3. IMPORT BARANG TENANT
        // =========================
        $sheetBarang = $spreadsheet->getSheetByName('barang_tenant');
        $barangRows = $sheetBarang->toArray();
        unset($barangRows[0]);

        $rowIndex = 1;

        foreach ($barangRows as $row) {
            $rowIndex++;

            if (!array_filter($row)) continue;

            if (!isset($tenantMap[$row[0]])) {
                return back()->with('error', "Kode Tenant '{$row[0]}' pada sheet BARANG tidak ditemukan di sheet TENANT MASUK. Cek baris ke-$rowIndex.");
            }

            BarangTenant::create([
                'tenant_masuk_id' => $tenantMap[$row[0]],
                'nama_barang'     => $row[1],
                'jumlah_barang'   => $row[2],
                'listrik'         => $row[3],
            ]);
        }

        return back()->with('success', 'Import berhasil!');
    }
}
