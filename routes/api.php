<?php

use App\Http\Controllers\Api\MaintenanceIntegrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('integration')->group(function () {
    Route::post('/pengajuan-proposal', [MaintenanceIntegrationController::class, 'store'])
        ->name('api.integration.pengajuan-proposal.store');

    Route::get('/pengajuan-proposal/{externalRef}/status', [MaintenanceIntegrationController::class, 'status'])
        ->name('api.integration.pengajuan-proposal.status');
});
