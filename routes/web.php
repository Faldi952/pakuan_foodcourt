<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\JenisTenantController;
use App\Http\Controllers\JenisMenuController;
use App\Http\Controllers\JenisBeritaAcaraController;
use App\Http\Controllers\OccupancyMonitoringController;
use App\Http\Controllers\TenantMasukController;
use App\Http\Controllers\TenantKeluarController;
use App\Http\Controllers\HistoryTenantController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\MonitoringPembayaranController;
use App\Http\Controllers\TenantImportController;
use App\Http\Controllers\KontrakSewaController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\SeleksiProposalController;
use App\Http\Controllers\MonitoringProposalController;
use App\Http\Controllers\FoodCourtAIController;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\PublicLelangController;
use App\Http\Controllers\MenuRekomendasiController;
use Illuminate\Support\Facades\Storage;

// STORAGE DIRECT SERVE FALLBACK (Solusi jika symlink server/hPanel/cPanel terputus - Cepat & Ter-cache di Browser)
Route::get('/storage/{path}', function (\Illuminate\Http\Request $request, $path) {
    // Cegah directory traversal
    $cleanPath = str_replace(['..', '\\'], ['', '/'], $path);
    $fullPath = storage_path('app/public/' . ltrim($cleanPath, '/'));

    if (!is_file($fullPath)) {
        abort(404);
    }

    $lastModified = filemtime($fullPath);
    $etag = '"' . md5($fullPath . '|' . $lastModified . '|' . filesize($fullPath)) . '"';

    // Jika gambar sudah ada di cache browser (304 Not Modified), langsung balas tanpa kirim ulang file
    if ($request->header('If-None-Match') === $etag) {
        return response('', 304, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'ETag' => $etag,
        ]);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
        'ETag' => $etag,
        'Last-Modified' => gmdate('D, d M Y H:i:s', $lastModified) . ' GMT',
    ]);
})->where('path', '.*')->withoutMiddleware([
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
]);

// LOGIN
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('auth');

// DASHBOARD
use App\Http\Controllers\AdminDashboardController;

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware(['web', 'auth', 'admin.or.mo.or.gm.or.spv']);


// =====================
// JENIS TENANT
// =====================

// INDEX (HALAMAN UTAMA)
Route::get('/admin/jenis-tenant', [JenisTenantController::class, 'index'])
    ->middleware('auth', 'feature:md-jenis-tenant')
    ->name('admin.jenis-tenant');

// CREATE
Route::get('/admin/jenis-tenant/create', [JenisTenantController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-tenant.create');

// STORE
Route::post('/admin/jenis-tenant', [JenisTenantController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-tenant.store');

// EDIT
Route::get('/admin/jenis-tenant/{jenisTenant}/edit', [JenisTenantController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-tenant.edit');

// UPDATE
Route::put('/admin/jenis-tenant/{jenisTenant}', [JenisTenantController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-tenant.update');

// DELETE
Route::delete('/admin/jenis-tenant/{jenisTenant}', [JenisTenantController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-tenant.destroy');

    Route::get('/admin/jenis-menu', [JenisMenuController::class, 'index'])
    ->middleware('auth', 'feature:md-jenis-menu')
    ->name('admin.jenis-menu.index');

Route::get('/admin/jenis-menu/create', [JenisMenuController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-menu.create');

Route::post('/admin/jenis-menu', [JenisMenuController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-menu.store');

Route::get('/admin/jenis-menu/{jenisMenu}/edit', [JenisMenuController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-menu.edit');

Route::put('/admin/jenis-menu/{jenisMenu}', [JenisMenuController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-menu.update');

Route::delete('/admin/jenis-menu/{jenisMenu}', [JenisMenuController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-menu.destroy');
    Route::get('/admin/jenis-berita-acara', [JenisBeritaAcaraController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.index');

Route::get('/admin/jenis-berita-acara/create', [JenisBeritaAcaraController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.create');

Route::post('/admin/jenis-berita-acara', [JenisBeritaAcaraController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.store');

Route::get('/admin/jenis-berita-acara/{jenisBeritaAcara}/edit', [JenisBeritaAcaraController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.edit');

Route::put('/admin/jenis-berita-acara/{jenisBeritaAcara}', [JenisBeritaAcaraController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.update');

Route::delete('/admin/jenis-berita-acara/{jenisBeritaAcara}', [JenisBeritaAcaraController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.jenis-berita-acara.destroy');
    Route::get('/admin/occupancy-monitoring', [OccupancyMonitoringController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.occupancy-monitoring.index');

Route::get('/admin/tenant-masuk', [TenantMasukController::class, 'index'])
    ->middleware('auth', 'feature:tenant-masuk')
    ->name('admin.tenant-masuk.index');

Route::get('/admin/tenant-masuk/create', [TenantMasukController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.create');

Route::post('/admin/tenant-masuk', [TenantMasukController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.store');

Route::get('/admin/tenant-masuk/{tenantMasuk}/edit', [TenantMasukController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.edit');

Route::put('/admin/tenant-masuk/{tenantMasuk}', [TenantMasukController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.update');

Route::delete('/admin/tenant-masuk/{tenantMasuk}', [TenantMasukController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.destroy');

// View detail tenant
Route::get('/admin/tenant-masuk/{tenantMasuk}', [TenantMasukController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.show');

// Print (HTML preview)
Route::get('/admin/tenant-masuk/{tenantMasuk}/print', [TenantMasukController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-masuk.print');

// =====================
// PENGAJUAN MENU TENANT (MODERASI ADMIN)
// =====================
Route::get('/admin/pengajuan-menu', [\App\Http\Controllers\Admin\AdminMenuSubmissionController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pengajuan-menu.index');

Route::get('/admin/pengajuan-menu/{id}', [\App\Http\Controllers\Admin\AdminMenuSubmissionController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pengajuan-menu.show');

Route::post('/admin/pengajuan-menu/{id}/approve', [\App\Http\Controllers\Admin\AdminMenuSubmissionController::class, 'approve'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pengajuan-menu.approve');

Route::post('/admin/pengajuan-menu/{id}/test-food', [\App\Http\Controllers\Admin\AdminMenuSubmissionController::class, 'testFood'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pengajuan-menu.test-food');

Route::post('/admin/pengajuan-menu/{id}/reject', [\App\Http\Controllers\Admin\AdminMenuSubmissionController::class, 'reject'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pengajuan-menu.reject');

Route::get('/admin/tenant-keluar', [TenantKeluarController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.index');

Route::get('/admin/tenant-keluar/create', [TenantKeluarController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.create');

Route::post('/admin/tenant-keluar', [TenantKeluarController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.store');

Route::get('/admin/tenant-keluar/{tenantKeluar}/edit', [TenantKeluarController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.edit');

Route::put('/admin/tenant-keluar/{tenantKeluar}', [TenantKeluarController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.update');

Route::delete('/admin/tenant-keluar/{tenantKeluar}', [TenantKeluarController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.destroy');

Route::get('/admin/tenant-keluar/{tenantKeluar}/print', [TenantKeluarController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.tenant-keluar.print');

// Surat Keputusan
Route::get('/admin/surat-keputusan', [\App\Http\Controllers\SuratKeputusanController::class, 'index'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.index');

Route::get('/admin/surat-keputusan/create', [\App\Http\Controllers\SuratKeputusanController::class, 'create'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.create');

Route::post('/admin/surat-keputusan', [\App\Http\Controllers\SuratKeputusanController::class, 'store'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.store');

Route::get('/admin/surat-keputusan/get-piutang/{id}', [\App\Http\Controllers\SuratKeputusanController::class, 'getPiutang'])
    ->middleware('auth');

Route::get('/admin/surat-keputusan/{id}', [\App\Http\Controllers\SuratKeputusanController::class, 'show'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.show');

Route::get('/admin/surat-keputusan/{id}/print', [\App\Http\Controllers\SuratKeputusanController::class, 'print'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.print');

Route::get('/admin/surat/{surat}/print', [\App\Http\Controllers\SuratController::class, 'print'])
    ->middleware('auth')
    ->name('admin.surat.print');

Route::delete('/admin/surat-keputusan/{id}', [\App\Http\Controllers\SuratKeputusanController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.surat-keputusan.destroy');

Route::get('/admin/history-tenant', [HistoryTenantController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.history-tenant.index');
Route::get('/admin/invoice', [InvoiceController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.index');

Route::get('/admin/invoice/create', [InvoiceController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.create');

Route::post('/admin/invoice', [InvoiceController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.store');

Route::get('/admin/invoice/{invoice}/edit', [InvoiceController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.edit');

Route::put('/admin/invoice/{invoice}', [InvoiceController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.update');

Route::delete('/admin/invoice/{invoice}', [InvoiceController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.destroy');
// Route untuk buat invoice semua tenant
Route::get('/admin/invoice/create-all', [InvoiceController::class, 'createAll'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.create.all');

Route::post('/admin/invoice/create-all', [InvoiceController::class, 'storeAll'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.store.all');

// Route untuk pembayaran
Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.index');

Route::get('/admin/pembayaran/create', [PembayaranController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.create');

Route::post('/admin/pembayaran', [PembayaranController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.store');

Route::get('/admin/pembayaran/{pembayaran}/edit', [PembayaranController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.edit');

Route::put('/admin/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.update');

Route::delete('/admin/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.destroy');

Route::get('/tenant/import', [TenantImportController::class, 'showImportForm']);
Route::post('/tenant/import', [TenantImportController::class, 'import'])->name('tenant.import');
Route::get('/admin/tenant-masuk/template', [TenantImportController::class, 'template'])
    ->name('admin.tenant-masuk.template');

Route::post('/admin/tenant-masuk/import', [TenantImportController::class, 'import'])
    ->name('admin.tenant-masuk.import');
Route::get('/admin/kontrak-sewa', [KontrakSewaController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.index');

Route::get('/admin/kontrak-sewa/create', [KontrakSewaController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.create');

Route::post('/admin/kontrak-sewa', [KontrakSewaController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.store');

Route::get('/admin/kontrak-sewa/{kontrakSewa}/edit', [KontrakSewaController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.edit');

Route::put('/admin/kontrak-sewa/{kontrakSewa}', [KontrakSewaController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.update');

Route::delete('/admin/kontrak-sewa/{kontrakSewa}', [KontrakSewaController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.destroy');

Route::get('/admin/kontrak-sewa/{kontrakSewa}', [KontrakSewaController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.kontrak-sewa.show');

Route::get('/admin/proposal', [ProposalController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.index');

Route::get('/admin/proposal/create', [ProposalController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.create');

Route::post('/admin/proposal', [ProposalController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.store');

Route::get('/admin/proposal/{proposal}/edit', [ProposalController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.edit');

Route::put('/admin/proposal/{proposal}', [ProposalController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.update');

Route::get('/admin/proposal/{proposal}', [ProposalController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.show');

Route::get('/admin/proposal/{proposal}/print', [ProposalController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.print');

Route::delete('/admin/proposal/{proposal}', [ProposalController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.proposal.destroy');

Route::get('/admin/seleksi-proposal', [SeleksiProposalController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm.or.spv')
    ->name('admin.seleksi-proposal.index');

Route::get('/admin/seleksi-proposal/create', [SeleksiProposalController::class, 'create'])
    ->middleware('auth', 'admin')
    ->name('admin.seleksi-proposal.create');

Route::post('/admin/seleksi-proposal', [SeleksiProposalController::class, 'store'])
    ->middleware('auth', 'admin')
    ->name('admin.seleksi-proposal.store');

Route::get('/admin/seleksi-proposal/{proposal}', [SeleksiProposalController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm.or.spv')
    ->name('admin.seleksi-proposal.show');

Route::put('/admin/seleksi-proposal/{proposal}', [SeleksiProposalController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm.or.spv')
    ->name('admin.seleksi-proposal.update');

Route::get('/admin/seleksi-proposal/{proposal}/print', [SeleksiProposalController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm.or.spv')
    ->name('admin.seleksi-proposal.print');

Route::get('/admin/monitoring-proposal', [MonitoringProposalController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm.or.spv')
    ->name('admin.monitoring-proposal.index');

Route::get('/admin/ai/chat', [FoodCourtAIController::class, 'viewChat'])
    ->middleware(['auth', 'admin'])
    ->name('admin.ai.chat.view');

Route::post('/admin/ai/chat', [FoodCourtAIController::class, 'chat'])
    ->middleware(['auth', 'admin'])
    ->name('admin.ai.chat.process');

use App\Http\Controllers\DepositController;

Route::get('/admin/deposit-masuk', [DepositController::class, 'indexMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.index');

Route::get('/admin/deposit-masuk/create', [DepositController::class, 'createMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.create');

Route::post('/admin/deposit-masuk', [DepositController::class, 'storeMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.store');

Route::get('/admin/deposit-masuk/{depositMasuk}/edit', [DepositController::class, 'editMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.edit');

Route::put('/admin/deposit-masuk/{depositMasuk}', [DepositController::class, 'updateMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.update');

Route::delete('/admin/deposit-masuk/{depositMasuk}', [DepositController::class, 'destroyMasuk'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-masuk.destroy');

// Deposit Keluar
Route::get('/admin/deposit-keluar', [DepositController::class, 'indexKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.index');

Route::get('/admin/deposit-keluar/create', [DepositController::class, 'createKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.create');

Route::post('/admin/deposit-keluar', [DepositController::class, 'storeKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.store');

Route::get('/admin/deposit-keluar/{depositKeluar}/edit', [DepositController::class, 'editKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.edit');

Route::put('/admin/deposit-keluar/{depositKeluar}', [DepositController::class, 'updateKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.update');

Route::delete('/admin/deposit-keluar/{depositKeluar}', [DepositController::class, 'destroyKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.destroy');

Route::get('/admin/deposit-keluar/{depositKeluar}', [DepositController::class, 'showKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.show');

Route::get('/admin/deposit-keluar/{depositKeluar}/print', [DepositController::class, 'printKeluar'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.deposit-keluar.print');

// Monitoring Deposit
Route::get('/admin/monitoring-deposit', [DepositController::class, 'indexMonitoring'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.monitoring-deposit.index');

Route::get('monitoring-pembayaran/export', [MonitoringPembayaranController::class, 'export'])
    ->name('admin.monitoring.export');

Route::get('/admin/monitoring-pembayaran', [MonitoringPembayaranController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.monitoring-pembayaran.index');

Route::get('/admin/berita-acara', [BeritaAcaraController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.index');

Route::get('/admin/berita-acara/create', [BeritaAcaraController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.create');

Route::post('/admin/berita-acara', [BeritaAcaraController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.store');

Route::get('/admin/berita-acara/{beritaAcara}/edit', [BeritaAcaraController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.edit');

Route::put('/admin/berita-acara/{beritaAcara}', [BeritaAcaraController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.update');

Route::delete('/admin/berita-acara/{beritaAcara}', [BeritaAcaraController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.destroy');

Route::delete('/admin/berita-acara/{beritaAcara}', [BeritaAcaraController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.destroy');

// --- TAMBAHKAN INI UNTUK FITUR ACC ---
Route::post('/admin/berita-acara/{id}/handle-approval', [BeritaAcaraController::class, 'handleApproval'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.handle-approval');

use App\Http\Controllers\DaftarMenuController;

Route::get('/admin/daftar-menu', [DaftarMenuController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.daftar-menu.index');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menu-rekomendasi', MenuRekomendasiController::class)->middleware('auth', 'admin.or.mo.or.gm');
});

use App\Http\Controllers\LaporanKerusakanController;

Route::get('/admin/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.index');

Route::get('/admin/laporan-kerusakan/create', [LaporanKerusakanController::class, 'create'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.create');

Route::post('/admin/laporan-kerusakan', [LaporanKerusakanController::class, 'store'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.store');

Route::get('/admin/laporan-kerusakan/{laporanKerusakan}/edit', [LaporanKerusakanController::class, 'edit'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.edit');

Route::put('/admin/laporan-kerusakan/{laporanKerusakan}', [LaporanKerusakanController::class, 'update'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.update');

Route::delete('/admin/laporan-kerusakan/{laporanKerusakan}', [LaporanKerusakanController::class, 'destroy'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.destroy');

use App\Http\Controllers\TenantAccountController;

Route::get('/admin/tenant-accounts', [TenantAccountController::class, 'index'])
    ->middleware('auth', 'feature:tools-akun-tenant')
    ->name('admin.tenant-accounts.index');

Route::get('/admin/tenant-accounts/create', [TenantAccountController::class, 'create'])
    ->middleware('auth', 'admin')
    ->name('admin.tenant-accounts.create');

Route::post('/admin/tenant-accounts', [TenantAccountController::class, 'store'])
    ->middleware('auth', 'admin')
    ->name('admin.tenant-accounts.store');

Route::get('/admin/tenant-accounts/{tenantAccount}/edit', [TenantAccountController::class, 'edit'])
    ->middleware('auth', 'admin')
    ->name('admin.tenant-accounts.edit');

Route::put('/admin/tenant-accounts/{tenantAccount}', [TenantAccountController::class, 'update'])
    ->middleware('auth', 'admin')
    ->name('admin.tenant-accounts.update');

Route::delete('/admin/tenant-accounts/{tenantAccount}', [TenantAccountController::class, 'destroy'])
    ->middleware('auth', 'admin')
    ->name('admin.tenant-accounts.destroy');
// ===============
// TENANT AUTH
// ===============
use App\Http\Controllers\TenantAuthController;

Route::middleware('guest:tenant')->group(function () {
    Route::get('/tenant/login', [TenantAuthController::class, 'showLoginForm'])
        ->name('tenant.login');

    Route::post('/tenant/login', [TenantAuthController::class, 'login'])
        ->name('tenant.login.submit');
});

Route::middleware('auth:tenant')->group(function () {
    Route::post('/tenant/logout', [TenantAuthController::class, 'logout'])
        ->name('tenant.logout');

    Route::get('/tenant/dashboard', [TenantAuthController::class, 'dashboard'])
        ->name('tenant.dashboard');

    // Update langsung tanpa ACC Admin (Foto Tenant, Harga Menu, Foto Menu)
    Route::post('/tenant/profile/foto', [TenantAuthController::class, 'updateFotoTenant'])
        ->name('tenant.update-foto');

    Route::put('/tenant/menu/{menu}/quick-update', [TenantAuthController::class, 'quickUpdateMenu'])
        ->name('tenant.menu.quick-update');

    Route::post('/tenant/relocation-submission', [TenantAuthController::class, 'submitRelocationRequest'])
        ->name('tenant.relocation.submit');

    // Pengajuan Menu dengan Persetujuan Admin (Tambah, Ganti, Hapus Menu)
    Route::post('/tenant/menu-submission', [TenantAuthController::class, 'submitMenuRequest'])
        ->name('tenant.menu.submit-request');
});

Route::get('/tenant/import/template', [TenantImportController::class, 'template'])->name('tenant.import.template');
Route::post('/tenant/import', [TenantImportController::class, 'import'])->name('tenant.import');
Route::get('/admin/pembayaran/get-invoices/{tenantId}', [App\Http\Controllers\PembayaranController::class, 'getInvoicesByTenant'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.getInvoices');

use App\Http\Controllers\PembayaranImportController;


Route::get('pembayaran/template', [PembayaranImportController::class, 'template'])->name('admin.pembayaran.template');
Route::post('pembayaran/import', [PembayaranImportController::class, 'import'])->name('admin.pembayaran.import_process');

// Pastikan route resource pembayaran ada DI BAWAH route import ini
Route::resource('pembayaran', App\Http\Controllers\PembayaranController::class);

use App\Http\Controllers\InvoiceImportController;
Route::get('/admin/invoice/template', [InvoiceImportController::class, 'template'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.template');

Route::post('/admin/invoice/import', [InvoiceImportController::class, 'import'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.import');
// ==========================================

Route::get('/admin/invoice/{invoice}/edit', [InvoiceController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.edit');

Route::put('/admin/invoice/{invoice}', [InvoiceController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.update');

Route::delete('/admin/invoice/{invoice}', [InvoiceController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.destroy');

Route::post('/invoice/{id}/send-wa', [App\Http\Controllers\InvoiceController::class, 'sendWhatsapp'])->name('admin.invoice.send_wa');
// Di routes/web.php
Route::get('/monitoring-pembayaran/reminder', [App\Http\Controllers\MonitoringPembayaranController::class, 'reminderPage'])
    ->name('admin.monitoring.reminder_page');
Route::post('/monitoring/reminder/store', [App\Http\Controllers\MonitoringPembayaranController::class, 'storeReminderHistory'])
    ->name('monitoring.reminder.store');
Route::post('/admin/invoice/bulk-delete', [InvoiceController::class, 'bulkDelete'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.bulk_delete');

Route::get('/admin/invoice/wa-data', [InvoiceController::class, 'getWaData'])
    ->name('admin.invoice.wa_data');
Route::post('/admin/invoice/bulk-send-wa', [InvoiceController::class, 'bulkSendWhatsapp'])
    ->name('admin.invoice.bulk_send_wa');

Route::post('/admin/pembayaran/bulk-delete', [PembayaranController::class, 'bulkDelete'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.bulk_delete');

Route::resource('pembayaran', PembayaranController::class);

// GALERI FOTO ADMIN
Route::middleware(['auth', 'feature:md-galeri'])->group(function () {
    Route::resource('admin/gallery', \App\Http\Controllers\Admin\GalleryController::class, ['names' => 'admin.gallery']);
});



// =====================
// FORM PUBLIK PENGAJUAN MENU OLEH TENANT
// =====================
Route::get('/pengajuan-menu', [\App\Http\Controllers\TenantMenuSubmissionController::class, 'index'])->name('pengajuan-menu.index');
Route::get('/pengajuan-menu/data-tenant/{id}', [\App\Http\Controllers\TenantMenuSubmissionController::class, 'getTenantData'])->name('pengajuan-menu.tenant-data');
Route::post('/pengajuan-menu/submit', [\App\Http\Controllers\TenantMenuSubmissionController::class, 'store'])->name('pengajuan-menu.store');
Route::get('/pengajuan-menu/sukses/{id}', [\App\Http\Controllers\TenantMenuSubmissionController::class, 'sukses'])->name('pengajuan-menu.sukses');
// ... Route invoice lainnya ...

Route::get('/admin/invoice/{invoice}/print', [InvoiceController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.invoice.print'); // <--- Tambahkan Baris Ini

// ... Route invoice lainnya ...
Route::get('/admin/pembayaran/{pembayaran}/print', [PembayaranController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.pembayaran.print');
Route::resource('pembayaran', PembayaranController::class);

use App\Http\Controllers\AdminAnalysisController;
Route::get('/admin/analysis/payment-trend', [AdminAnalysisController::class, 'paymentTrend'])
    ->middleware(['auth', 'admin.or.mo.or.gm']) // Middleware disamakan dengan dashboard
    ->name('admin.analysis.payment');

// Route untuk melihat history seleksi (yang sudah selesai)
Route::get('admin/seleksi-proposal-history', [SeleksiProposalController::class, 'history'])
    ->middleware(['auth', 'admin.or.mo.or.gm.or.spv'])
    ->name('admin.seleksi-proposal.history');

// Route untuk aksi reset/batal keputusan
Route::put('admin/seleksi-proposal/{proposal}/reset', [SeleksiProposalController::class, 'resetDecision'])
    ->middleware(['auth', 'admin.or.mo.or.gm.or.spv'])
    ->name('admin.seleksi-proposal.reset');

Route::delete('admin/seleksi-proposal/{proposal}', [SeleksiProposalController::class, 'destroy'])
    ->middleware(['auth', 'admin.or.mo.or.gm.or.spv'])
    ->name('admin.seleksi-proposal.destroy');
use App\Http\Controllers\BarangLelangController;

Route::middleware(['auth', 'admin.or.mo.or.gm'])->prefix('admin')->name('admin.')->group(function () {

    // 1. Halaman Index (Daftar Tenant)
    Route::get('/barang-lelang', [BarangLelangController::class, 'index'])->name('barang-lelang.index');

    // 2. Halaman Semua Barang (Global)
    Route::get('/barang-lelang/all', [BarangLelangController::class, 'allGoods'])->name('barang-lelang.all');

    // 3. Halaman Daftar Barang per Tenant
    Route::get('/barang-lelang/tenant/{id}', [BarangLelangController::class, 'show'])->name('barang-lelang.tenant');

    // 4. Halaman Detail/Edit Barang
    Route::get('/barang-lelang/item/{id}', [BarangLelangController::class, 'editItem'])->name('barang-lelang.edit-item');

    // 5. Simpan Barang Baru (Penyebab Error Anda)
    Route::post('/barang-lelang/store', [BarangLelangController::class, 'store'])->name('barang-lelang.store');

    // 6. Update Status
    Route::patch('/barang-lelang/{id}/status', [BarangLelangController::class, 'updateStatus'])->name('barang-lelang.update-status');

    // 7. Hapus Barang
    Route::delete('/barang-lelang/{id}', [BarangLelangController::class, 'destroy'])->name('barang-lelang.destroy');
    // 8. Proses Update Data Barang (Tambahkan ini)
    Route::put('/barang-lelang/{id}', [BarangLelangController::class, 'update'])->name('barang-lelang.update');
    Route::get('/barang-lelang/print-recap', [BarangLelangController::class, 'printRecap'])->name('barang-lelang.print-recap');
});

// =====================
// DENAH FOOD COURT 3D BUILDER (ADMIN & PUBLIC API)
// =====================
use App\Http\Controllers\Admin\FloorPlanController;

Route::middleware(['auth', 'admin.or.mo.or.gm'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/denah', [FloorPlanController::class, 'index'])->name('denah.index');
    Route::post('/denah/save', [FloorPlanController::class, 'save'])->name('denah.save');
    Route::post('/denah/reset', [FloorPlanController::class, 'reset'])->name('denah.reset');
});
Route::get('/api/denah-layout', [FloorPlanController::class, 'getLiveLayout'])->name('api.denah.layout');

// Tambahkan baris ini di routes/web.php
Route::get('/admin/berita-acara/{beritaAcara}', [BeritaAcaraController::class, 'show'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.show');
Route::get('/admin/berita-acara/{beritaAcara}/print', [BeritaAcaraController::class, 'print'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.berita-acara.print');
// Tambahkan di bagian atas bersama use Controller lainnya
use App\Http\Controllers\KomplainController;

// ... (kode lainnya)

// PENGELOLAAN KOMPLAIN
Route::get('/admin/komplain', [KomplainController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.index');

Route::get('/admin/komplain/create', [KomplainController::class, 'create'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.create');

Route::post('/admin/komplain', [KomplainController::class, 'store'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.store');

Route::get('/admin/komplain/{komplain}/edit', [KomplainController::class, 'edit'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.edit');

Route::put('/admin/komplain/{komplain}', [KomplainController::class, 'update'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.update');

Route::delete('/admin/komplain/{komplain}', [KomplainController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.destroy');

Route::patch('/admin/komplain/{komplain}/status', [KomplainController::class, 'updateStatus'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.komplain.updateStatus');
    // Laporan Kerusakan Tindak Lanjut
use App\Http\Controllers\MaintenanceContactController;

Route::get('/admin/laporan-kerusakan/print-all', [LaporanKerusakanController::class, 'printAll'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.laporan-kerusakan.print-all');

Route::resource('/admin/maintenance-contacts', MaintenanceContactController::class)
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->names('admin.maintenance-contacts');

// 2. Route tindak lanjut
Route::get('/admin/laporan-kerusakan/{laporanKerusakan}/tindak-lanjut', [LaporanKerusakanController::class, 'tindakLanjut'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.tindak-lanjut');

Route::put('/admin/laporan-kerusakan/{laporanKerusakan}/tindak-lanjut', [LaporanKerusakanController::class, 'updateTindakLanjut'])
    ->middleware('auth', 'feature:kerusakan-main')
    ->name('admin.laporan-kerusakan.update-tindak-lanjut');

// 3. Resource diletakkan di paling bawah
Route::resource('/admin/laporan-kerusakan', LaporanKerusakanController::class)
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->names('admin.laporan-kerusakan');
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\SuratController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Master Nama Surat
    Route::resource('jenis-surat', JenisSuratController::class);

    // Pembuatan Surat
    Route::resource('surat', SuratController::class);
});
use App\Http\Controllers\SaranKritikController; // <--- Jangan lupa import ini di paling atas file

// MANAJEMEN SARAN & KRITIK
Route::get('/admin/saran-kritik', [SaranKritikController::class, 'index'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.saran.index');

Route::delete('/admin/saran-kritik/{id}', [SaranKritikController::class, 'destroy'])
    ->middleware('auth', 'admin.or.mo.or.gm')
    ->name('admin.saran.destroy');

use App\Http\Controllers\LandingPageController;

// --- ROUTE PUBLIK ---
Route::controller(LandingPageController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/tenants', 'daftarTenant')->name('daftar.tenant');
    Route::get('/tenant/{id}', 'show')->name('tenant.show');
    Route::get('/info-sewa', 'infoSewa')->name('info.sewa');
    Route::get('/info-proposal', 'infoProposal')->name('info.proposal');

    Route::get('/saran', 'saran')->name('saran.index');

    Route::get('/formulir-proposal', fn() => redirect('/#form-proposal'))->name('landing.formulir-proposal');
    Route::post('/formulir-proposal', 'storeProposal')->middleware('throttle:20,1');
    Route::post('/store-proposal', 'storeProposal')->middleware('throttle:20,1')->name('landing.store-proposal');

    // Download Menu
    Route::get('/download-menu-aktif', 'downloadActiveMenu')->name('download.menu.aktif');
    Route::get('/download-menu-rekomendasi', 'downloadRecommendedMenu')->name('download.menu.rekomendasi');
});

// Redirect legacy event URLs to home
Route::redirect('/info-event', '/');
Route::redirect('/admin/jadwal-event', '/admin/dashboard');

use App\Http\Controllers\PublicChatbotController;
// AI Chatbot Concierge Publik (24 Jam)
Route::post('/chatbot/ask', [PublicChatbotController::class, 'ask'])->name('chatbot.ask');

// Route Publik (Bisa diakses siapa saja)
Route::get('/lelang', [PublicLelangController::class, 'index'])->name('public.lelang.index');
Route::get('/lelang/activity', [PublicLelangController::class, 'activity'])->name('public.lelang.activity');
Route::get('/lelang/{id}', [PublicLelangController::class, 'show'])->name('public.lelang.show');
Route::post('/lelang/{id}/bid', [PublicLelangController::class, 'submitBid'])->name('public.lelang.bid');

// Route untuk Proses Simpan (Post Form)
Route::post('/saran', [SaranKritikController::class, 'store'])->middleware('throttle:20,1')->name('saran.store');
Route::get('/occupancy-monitoring', [OccupancyMonitoringController::class, 'index'])->name('occupancy.index');
Route::post('/admin/tenant/{id}/toggle-status', [OccupancyMonitoringController::class, 'toggleStatus'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('tenant.toggle-status');
Route::post('/admin/tenant/{id}/toggle-wa', [OccupancyMonitoringController::class, 'toggleWa'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('tenant.toggle-wa');
Route::post('/admin/tenant/{id}/update-priority', [OccupancyMonitoringController::class, 'updatePriority'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('tenant.update-priority');
use App\Http\Controllers\SesiMejaController;

// ROUTE SCAN MEJA (Public)
Route::get('/scan', [SesiMejaController::class, 'scan'])->name('scan.meja');
Route::post('/dummy-order', [SesiMejaController::class, 'dummyOrder'])->name('dummy.order');
Route::post('/ping-meja', [SesiMejaController::class, 'ping'])->name('ping.meja');

// ROUTE ADMIN MONITORING MEJA
Route::get('/admin/monitoring-meja', [SesiMejaController::class, 'adminMonitoring'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.monitoring-meja');
Route::get('/admin/log-pengunjung-meja', [SesiMejaController::class, 'adminLogPengunjung'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.log-pengunjung-meja');
Route::get('/admin/api/meja-status', [SesiMejaController::class, 'apiStatus'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.api.meja-status');
Route::post('/admin/api/meja-clear/{meja}', [SesiMejaController::class, 'clearMeja'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.api.meja-clear');

Route::post('/admin/meja', [SesiMejaController::class, 'storeMeja'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.meja.store');

Route::put('/admin/meja/{id}', [SesiMejaController::class, 'updateMeja'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.meja.update');

Route::delete('/admin/meja/{id}', [SesiMejaController::class, 'destroyMeja'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.meja.destroy');

Route::get('/admin/meja-print', [SesiMejaController::class, 'printA4'])
    ->middleware(['auth', 'admin.or.mo.or.gm'])
    ->name('admin.meja.print');
Route::get('/q/{token}', [\App\Http\Controllers\MagicLinkController::class, 'authenticate'])->name('magic.login');
Route::post('/q/{token}/verify', [\App\Http\Controllers\MagicLinkController::class, 'verifyPin'])->name('magic.verify');
Route::get('/q-exit', [\App\Http\Controllers\MagicLinkController::class, 'exitIsolated'])->name('magic.exit');

Route::prefix('admin')->middleware(['auth', 'feature:sys-magic-links'])->group(function () {
    Route::get('/magic-links', [\App\Http\Controllers\MagicLinkController::class, 'index'])->name('admin.magic-links.index');
    Route::post('/magic-links', [\App\Http\Controllers\MagicLinkController::class, 'store'])->name('admin.magic-links.store');
    Route::put('/magic-links/{id}', [\App\Http\Controllers\MagicLinkController::class, 'update'])->name('admin.magic-links.update');
    Route::delete('/magic-links/{id}', [\App\Http\Controllers\MagicLinkController::class, 'destroy'])->name('admin.magic-links.destroy');
});

Route::middleware(['auth', 'admin.or.mo.or.gm'])->prefix('admin/barcode-generator')->name('admin.barcode-generator.')->group(function () {
    Route::get('/', [\App\Http\Controllers\BarcodeGeneratorController::class, 'index'])->name('index');
    Route::post('/', [\App\Http\Controllers\BarcodeGeneratorController::class, 'store'])->name('store');
    Route::put('/{id}', [\App\Http\Controllers\BarcodeGeneratorController::class, 'update'])->name('update');
    Route::delete('/{id}', [\App\Http\Controllers\BarcodeGeneratorController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/print', [\App\Http\Controllers\BarcodeGeneratorController::class, 'print'])->name('print');
});

// USER MANAGEMENT & FEATURES
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FeatureController;

Route::middleware(['auth', 'feature:sys-mgmt'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::get('features', [FeatureController::class, 'index'])->name('features.index');
    Route::post('features/{feature}/toggle', [FeatureController::class, 'toggle'])->name('features.toggle');
    Route::post('features/toggle-role', [FeatureController::class, 'toggleRole'])->name('features.toggle-role');
    Route::post('features/toggle-user', [FeatureController::class, 'toggleUser'])->name('features.toggle-user');
});

// MANAJEMEN MITRA / SPONSOR
use App\Http\Controllers\MitraBrandController;
Route::middleware(['auth', 'admin.or.mo.or.gm'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('mitra', MitraBrandController::class);
});

use App\Http\Controllers\PengajuanProposalController;
use App\Http\Controllers\ProposalAccController;

Route::middleware(['auth', 'admin.or.mo.or.gm'])->prefix('admin')->name('admin.')->group(function () {
    // Buat/Edit/Delete
    Route::middleware('feature:prop-pengajuan-buat')->group(function () {
        Route::get('pengajuan-proposal/create', [PengajuanProposalController::class, 'create'])->name('pengajuan-proposal.create');
        Route::post('pengajuan-proposal', [PengajuanProposalController::class, 'store'])->name('pengajuan-proposal.store');
        Route::get('pengajuan-proposal/{pengajuan_proposal}/edit', [PengajuanProposalController::class, 'edit'])->name('pengajuan-proposal.edit');
        Route::put('pengajuan-proposal/{pengajuan_proposal}', [PengajuanProposalController::class, 'update'])->name('pengajuan-proposal.update');
        Route::delete('pengajuan-proposal/{pengajuan_proposal}', [PengajuanProposalController::class, 'destroy'])->name('pengajuan-proposal.destroy');
    });

    // Lihat (index, show, print, signatures)
    Route::middleware('feature:prop-pengajuan-lihat')->group(function () {
        Route::get('pengajuan-proposal', [PengajuanProposalController::class, 'index'])->name('pengajuan-proposal.index');
        Route::get('pengajuan-proposal/{pengajuan_proposal}', [PengajuanProposalController::class, 'show'])->name('pengajuan-proposal.show');
        Route::get('pengajuan-proposal/{pengajuan_proposal}/print', [PengajuanProposalController::class, 'print'])->name('pengajuan-proposal.print');
        Route::post('pengajuan-proposal/{pengajuan_proposal}/signatures', [PengajuanProposalController::class, 'storeSignatures'])->name('pengajuan-proposal.store-signatures');
    });

    // Proposal ACC (Approved Proposals)
    Route::middleware('feature:prop-acc-buat')->group(function () {
        Route::get('proposal-acc/create', [ProposalAccController::class, 'create'])->name('proposal-acc.create');
        Route::post('proposal-acc', [ProposalAccController::class, 'store'])->name('proposal-acc.store');
        Route::get('proposal-acc/{proposal_acc}/edit', [ProposalAccController::class, 'edit'])->name('proposal-acc.edit');
        Route::put('proposal-acc/{proposal_acc}', [ProposalAccController::class, 'update'])->name('proposal-acc.update');
        Route::delete('proposal-acc/{proposal_acc}', [ProposalAccController::class, 'destroy'])->name('proposal-acc.destroy');
        Route::get('proposal-acc/get-items/{id}', [ProposalAccController::class, 'getProposalItems'])->name('proposal-acc.get-items');
    });

    Route::middleware('feature:prop-acc-lihat')->group(function () {
        Route::get('proposal-acc', [ProposalAccController::class, 'index'])->name('proposal-acc.index');
        Route::get('proposal-acc/{proposal_acc}', [ProposalAccController::class, 'show'])->name('proposal-acc.show');
        Route::get('proposal-acc/{proposal_acc}/print', [ProposalAccController::class, 'print'])->name('proposal-acc.print');
    });

    // Landing Proposals (Proposal Landing)
    Route::middleware('feature:prop-landing')->group(function () {
        Route::get('proposal-landing', [\App\Http\Controllers\ProposalLandingController::class, 'index'])->name('proposal-landing.index');
        Route::get('proposal-landing/{proposal}', [\App\Http\Controllers\ProposalLandingController::class, 'show'])->name('proposal-landing.show');
        Route::put('proposal-landing/{proposal}', [\App\Http\Controllers\ProposalLandingController::class, 'update'])->name('proposal-landing.update');
        Route::delete('proposal-landing/{proposal}', [\App\Http\Controllers\ProposalLandingController::class, 'destroy'])->name('proposal-landing.destroy');
    });
});

// Route Sementara untuk sinkronisasi database di hpanel via browser
Route::get('/db-sync', function () {
    try {
        // Resolve all possible public storage paths
        $pathsToLink = [
            public_path('storage'),
        ];
        $hostingerPublicHtml = base_path('../public_html');
        if (is_dir($hostingerPublicHtml)) {
            $pathsToLink[] = $hostingerPublicHtml . '/storage';
        }
        $pathsToLink = array_unique($pathsToLink);

        $target = storage_path('app/public');

        // Hapus/rename link storage yang rusak atau folder bentrok jika ada di semua lokasi
        foreach ($pathsToLink as $storagePath) {
            if (file_exists($storagePath)) {
                if (is_link($storagePath) || is_file($storagePath)) {
                    @unlink($storagePath);
                } else {
                    @rename($storagePath, $storagePath . '_old_' . time());
                }
            }

            // Buat ulang symbolic link secara native
            try {
                @symlink($target, $storagePath);
            } catch (\Throwable $e) {
                // Fallback jika di lokal Windows
                if (PHP_OS_FAMILY === 'Windows') {
                    $mode = is_dir($target) ? 'J' : 'H';
                    @exec("mklink /{$mode} \"{$storagePath}\" \"{$target}\"");
                }
            }
        }

        // Perbaiki permission folder dan file secara rekursif agar web server bisa membaca (mengatasi 403)
        if (is_dir($target)) {
            @chmod($target, 0755);
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($target, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($iterator as $item) {
                if ($item->isDir()) {
                    @chmod($item->getPathname(), 0755);
                } else {
                    @chmod($item->getPathname(), 0644);
                }
                                                        }
        }

        // Jalankan migrasi khusus tabel galleries agar tidak bentrok dengan tabel lain
        \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--path' => 'database/migrations/2026_07_29_150714_create_galleries_table.php',
            '--force' => true
        ]);

        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'AppFeatureSeeder',
            '--force' => true
        ]);

        $users = \App\Models\User::all();
        $features = \App\Models\AppFeature::all();
        $count = 0;
        foreach ($users as $user) {
            foreach ($features as $feature) {
                $inserted = \Illuminate\Support\Facades\DB::table('app_feature_user')->insertOrIgnore([
                    'user_id' => $user->id,
                    'app_feature_id' => $feature->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                if ($inserted) $count++;
            }
        }
        return "Storage link recreated and database synced successfully! (" . $count . " associations created)";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});
