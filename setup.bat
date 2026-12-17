@echo off
REM ==========================================================
REM  Setup otomatis PinjamBuku.id untuk Laragon (Windows)
REM  Jalankan dari Terminal Laragon di dalam folder proyek:
REM      setup.bat
REM ==========================================================

echo [1/5] Menyiapkan file .env ...
if not exist .env copy .env.example .env >nul

echo [2/5] Memeriksa library (vendor) ...
if not exist vendor\autoload.php (
    call composer install --no-interaction
)

echo [3/5] Membuat APP_KEY ...
findstr /C:"APP_KEY=base64" .env >nul || php artisan key:generate --force

echo [4/5] Membuat database "pinjambuku" (jika belum ada) ...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pinjambuku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

echo [5/5] Membuat tabel dan mengisi data contoh ...
php artisan migrate:fresh --seed --force
php artisan optimize:clear >nul

echo.
echo Selesai! Buka http://pinjambuku.test (atau http://localhost/pinjambuku/public)
echo Admin   : admin@pinjambuku.test / admin123
echo Anggota : budi@pinjambuku.test  / anggota123
pause
