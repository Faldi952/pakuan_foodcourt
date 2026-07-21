<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\AppFeature;
foreach(AppFeature::all() as $f) {
    echo $f->id . ': ' . $f->slug . PHP_EOL;
}
