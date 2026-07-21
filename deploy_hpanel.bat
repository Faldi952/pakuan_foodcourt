@echo off
echo.
echo ============================================================
echo   SCRIPT OPTIMASI UNTUK hPANEL (Hostinger)
echo   Jalankan perintah ini via SSH Terminal hPanel
echo   SETELAH upload semua file ke server
echo ============================================================
echo.
echo Perintah yang perlu dijalankan (via SSH hPanel Terminal):
echo.
echo 1. Install dependencies (tanpa dev packages):
echo    composer install --optimize-autoloader --no-dev
echo.
echo 2. Cache config, route, dan views:
echo    php artisan config:cache
echo    php artisan route:cache
echo    php artisan view:cache
echo    php artisan optimize
echo.
echo 3. Jalankan migration:
echo    php artisan migrate --force
echo.
echo 4. Buat symlink storage:
echo    php artisan storage:link
echo.
echo 5. Set permissions folder (via File Manager hPanel):
echo    storage/         - chmod 775
echo    bootstrap/cache/ - chmod 775
echo.
echo ============================================================
echo   CHECKLIST SEBELUM UPLOAD
echo ============================================================
echo.
echo [x] APP_DEBUG=false  di .env server
echo [x] APP_ENV=production  di .env server
echo [x] APP_URL=https://domain-anda.com  di .env server
echo [x] DB_* sudah diisi dengan credentials hPanel
echo [x] BROADCAST_CONNECTION=log  (matikan WebSocket)
echo.
pause
