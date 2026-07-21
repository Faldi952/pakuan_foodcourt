<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TenantKeluar;

$tenants = TenantKeluar::all();
echo "Total Tenant Keluar: " . $tenants->count() . "\n";

foreach ($tenants as $tk) {
    $tm = $tk->tenantMasuk;
    if ($tm) {
        echo "Tenant: " . $tm->nama_tenant . " | Menu Count: " . $tm->menus->count() . "\n";
    } else {
        echo "Tenant: " . $tk->nama_tenant . " (No TenantMasuk Link Found)\n";
    }
}
