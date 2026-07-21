<?php

namespace App\Console\Commands;

use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use App\Models\KontrakSewa;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyKontrakSewa extends Command
{
    protected $signature = 'kontrak-sewa:generate-monthly';
    protected $description = 'Generate monthly contracts for active tenants';

    public function handle()
    {
        $this->info('Generating monthly contracts...');

        // Ambil tenant yang aktif (masuk, belum keluar)
        $tenantMasukIds = TenantMasuk::pluck('id')->toArray();
        $tenantKeluarIds = TenantKeluar::whereIn('tenant_masuk_id', $tenantMasukIds)->pluck('tenant_masuk_id')->toArray();

        $tenantsAktif = TenantMasuk::whereNotIn('id', $tenantKeluarIds)->get();

        foreach ($tenantsAktif as $tenant) {
            // Cek apakah sudah ada kontrak bulan ini
            $bulan = now()->format('m');
            $tahun = now()->format('Y');

            $existingKontrak = KontrakSewa::where('tenant_masuk_id', $tenant->id)
                ->whereMonth('tanggal_mulai', $bulan)
                ->whereYear('tanggal_mulai', $tahun)
                ->first();

            if (!$existingKontrak) {
                // Ambil jenis tenant untuk harga sewa
                $kodePrefix = explode(' ', $tenant->kode_tenant)[0];
                $jenisTenant = JenisTenant::where('kode_tenant', $kodePrefix)->first();

                if ($jenisTenant) {
                    $hargaSewa = $jenisTenant->harga_sewa;

                    // Hitung tanggal mulai dan selesai (misal: bulan ini)
                    $tanggalMulai = now()->startOfMonth();
                    $tanggalSelesai = now()->endOfMonth();

                    KontrakSewa::create([
                        'tenant_masuk_id' => $tenant->id,
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'keterangan' => "Kontrak bulan ini ({$tanggalMulai->format('M Y')})",
                    ]);

                    $this->info("Kontrak otomatis dibuat untuk {$tenant->nama_tenant}");
                }
            } else {
                $this->info("Kontrak sudah ada untuk {$tenant->nama_tenant} bulan ini.");
            }
        }

        $this->info('Monthly contract generation completed.');
    }
}
