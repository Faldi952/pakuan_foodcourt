<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\GenerateMonthlyInvoices::class,
        Commands\CheckKontrakSewa::class,
        Commands\GenerateMonthlyKontrakSewa::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Invoice otomatis
        $schedule->command('invoices:generate-monthly')->monthlyOn(1, '00:00');

        // Kontrak sewa otomatis
        $schedule->command('kontrak-sewa:generate-monthly')->monthlyOn(1, '00:00');

        // Cek kontrak yang akan habis (setiap hari)
        $schedule->command('kontrak-sewa:check-expiration')->daily();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
