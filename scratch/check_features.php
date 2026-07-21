<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\User;
foreach(User::all() as $u) {
    echo $u->name . ': ' . implode(',', $u->features->pluck('slug')->toArray()) . PHP_EOL;
}
