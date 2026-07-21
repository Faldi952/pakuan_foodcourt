<?php

namespace App\Console\Commands;

use App\Models\JenisTenant;
use App\Models\TenantMasuk;
use App\Models\TenantKeluar;
use App\Models\KontrakSewa;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckKontrakSewa extends Command
{
    protected $signature = 'kontrak-sewa:check-expiration';
    protected $description = 'Check and notify about expiring contracts';

    public function handle()
    {
        $this->info('Checking expiring contracts...');

        // Ambil semua kontrak yang akan habis dalam 7 hari
        $expiringContracts = KontrakSewa::whereDate('tanggal_selesai', '<=', Carbon::now()->addDays(7))
            ->whereDate('tanggal_selesai', '>', Carbon::now())
            ->with('tenantMasuk')
            ->get();

        foreach ($expiringContracts as $contract) {
            $daysLeft = Carbon::parse($contract->tanggal_selesai)->diffInDays(Carbon::now());

            $this->info("Kontrak untuk {$contract->tenantMasuk->nama_tenant} akan habis dalam {$daysLeft} hari ({$contract->tanggal_selesai}).");
        }

        $this->info('Contract expiration check completed.');
    }
}
