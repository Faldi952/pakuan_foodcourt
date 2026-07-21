@echo off
start cmd /k "php artisan serve --host=192.168.0.190 --port=8001"
start cmd /k "php artisan reverb:start"
start cmd /k "php artisan queue:work"
echo Sistem FoodCourt sedang berjalan...
pause
Route::put('/admin/barang-lelang/{id}', [BarangLelangController::class, 'update'])->name('admin.barang-lelang.update');
