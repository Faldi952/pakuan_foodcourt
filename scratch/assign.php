<?php

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\AppFeature;
use Illuminate\Support\Facades\DB;

foreach (User::all() as $user) {
    foreach (AppFeature::all() as $feature) {
        DB::table('app_feature_user')->insertOrIgnore([
            'user_id' => $user->id,
            'app_feature_id' => $feature->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}

echo "Successfully assigned all features to all users.\n";
