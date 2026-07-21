<?php

namespace App\Observers;

use App\Events\RefreshHalaman;

class GlobalObserver
{
    // Fungsi ini jalan otomatis setiap ada Insert, Update, atau Delete
    public function saved($model) { event(new RefreshHalaman()); }
    public function deleted($model) { event(new RefreshHalaman()); }
}
