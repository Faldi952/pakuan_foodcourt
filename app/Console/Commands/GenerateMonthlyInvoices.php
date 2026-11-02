<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'invoices:generate-monthly';
    protected $description = 'Generate monthly invoices for active tenants';

    public function handle()
    {
        $this->info('Starting monthly invoice generation...');

        // Ambil bulan dan tahun ini
        $bulan = now()->month;
        $tahun = now()->year;

        // Ambil tenant aktif
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();

        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        foreach ($tenantsAktif as $tenant) {
            // Cek apakah sudah ada invoice untuk bulan ini
            $cekInvoice = Invoice::where('kode_tenant', $tenant->kode_tenant)
                ->where('bulan', str_pad($bulan, 2, '0', STR_PAD_LEFT))
                ->where('tahun', $tahun)
                ->first();

            if (!$cekInvoice) {
                // Ambil jenis tenant untuk harga sewa
                $jenisTenant = JenisTenant::where('kode_tenant', substr($tenant->kode_tenant, 0, 2))->first();

                if ($jenisTenant) {
                    $hargaSewa = $jenisTenant->harga_sewa;

                    // Generate kode invoice otomatis
                    $last = Invoice::orderBy('id', 'desc')->first();
                    $nomor = $last ? (int)substr($last->kode_invoice, -4) + 1 : 1;
                    $kode = 'INV-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

                    // Hitung tanggal jatuh tempo (tanggal 7 setiap bulan)
                    $tanggalJatuhTempo = \Carbon\Carbon::create($tahun, $bulan, 7);

                    Invoice::create([
                        'kode_invoice' => $kode,
                        'nama_tenant' => $tenant->nama_tenant,
                        'kode_tenant' => $tenant->kode_tenant,
                        'jumlah_tagihan' => $hargaSewa,
                        'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                        'status' => 'pending',
                        'periode' => 'bulanan',
                        'tenant_masuk_id' => $tenant->id,
                        'bulan' => str_pad($bulan, 2, '0', STR_PAD_LEFT),
                        'tahun' => $tahun,
                    ]);

                    $this->info("Invoice created for {$tenant->nama_tenant} ({$kode})");
                }
            } else {
                $this->info("Invoice already exists for {$tenant->nama_tenant} in {$bulan}/{$tahun}");
            }
        }

        $this->info('Monthly invoice generation completed.');
    }
}
