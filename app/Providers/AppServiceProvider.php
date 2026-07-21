<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Tambahkan ini untuk mengubah path public ke root (public_html)
        //$this->app->usePublicPath(base_path());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pantau model-model ini secara otomatis
        \App\Models\BeritaAcara::observe(\App\Observers\GlobalObserver::class);
        \App\Models\DepositKeluar::observe(\App\Observers\GlobalObserver::class);
        \App\Models\DepositMasuk::observe(\App\Observers\GlobalObserver::class);
        \App\Models\Invoice::observe(\App\Observers\GlobalObserver::class);
        \App\Models\JenisBeritaAcara::observe(\App\Observers\GlobalObserver::class);
        \App\Models\JenisMenu::observe(\App\Observers\GlobalObserver::class);
        \App\Models\JenisTenant::observe(\App\Observers\GlobalObserver::class);
        \App\Models\BarangTenant::observe(\App\Observers\GlobalObserver::class);
        \App\Models\KontrakSewa::observe(\App\Observers\GlobalObserver::class);
        \App\Models\LaporanKerusakan::observe(\App\Observers\GlobalObserver::class);
        \App\Models\MenuTenant::observe(\App\Observers\GlobalObserver::class);
        \App\Models\MonitoringDeposit::observe(\App\Observers\GlobalObserver::class);
        \App\Models\Pembayaran::observe(\App\Observers\GlobalObserver::class);
        \App\Models\Proposal::observe(\App\Observers\GlobalObserver::class);
        \App\Models\ReminderHistory::observe(\App\Observers\GlobalObserver::class);
        \App\Models\TenantAccount::observe(\App\Observers\GlobalObserver::class);
        \App\Models\TenantKeluar::observe(\App\Observers\GlobalObserver::class);
        \App\Models\TenantMasuk::observe(\App\Observers\GlobalObserver::class);
        \App\Models\User::observe(\App\Observers\GlobalObserver::class);
        // Tambahkan model lain di sini sesuai kebutuhan
    }
}
