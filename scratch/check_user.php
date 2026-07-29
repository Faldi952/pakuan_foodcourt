<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\AppFeature;
use Illuminate\Support\Facades\DB;

$user = User::where('role', 'admin')->first();
if (!$user) {
    echo "No admin user found.\n";
    exit;
}

echo "Admin User: " . $user->name . " (ID: " . $user->id . ")\n";

$features = ['prop-pengajuan-lihat', 'prop-pengajuan-buat'];

foreach ($features as $slug) {
    $feature = AppFeature::where('slug', $slug)->first();
    if (!$feature) {
        echo "Feature $slug: NOT FOUND in database.\n";
        continue;
    }
    
    $is_active = $feature->is_active;
    $user_assigned = DB::table('app_feature_user')
        ->where('app_feature_id', $feature->id)
        ->where('user_id', $user->id)
        ->exists();
        
    echo "Feature: $slug\n";
    echo "  - Is active globally: " . ($is_active ? "YES" : "NO") . "\n";
    echo "  - Assigned to user: " . ($user_assigned ? "YES" : "NO") . "\n";
}
