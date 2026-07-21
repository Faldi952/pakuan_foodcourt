<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TenantKeluar;
use App\Models\MenuRekomendasi;

$tenants = TenantKeluar::all();
$count = 0;

foreach ($tenants as $tk) {
    $tm = $tk->tenantMasuk;
    if ($tm) {
        foreach ($tm->menus as $m) {
            MenuRekomendasi::firstOrCreate(
                ['nama_menu' => $m->nama_menu, 'asal_tenant_nama' => $tm->nama_tenant],
                [
                    'harga_menu' => $m->harga_menu,
                    'jenis_menu' => $m->jenis_menu,
                    'kategori_menu' => $m->kategori_menu,
                    'foto_menu_path' => $m->foto_menu_path
                ]
            );
            $count++;
        }
    }
}

echo "Berhasil memindahkan $count menu ke rekomendasi.\n";
