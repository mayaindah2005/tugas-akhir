@echo off
set MYSQL_BIN=C:\xampp\mysql\bin\mysql.exe
set MYSQL_PORT=3309

echo Membuat database peminjaman_lab di port %MYSQL_PORT%...
"%MYSQL_BIN%" -u root -P %MYSQL_PORT% -e "CREATE DATABASE IF NOT EXISTS peminjaman_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 (
    echo Gagal: pastikan MySQL di XAMPP Control Panel sudah START ^(port %MYSQL_PORT%^).
    pause
    exit /b 1
)

cd /d "%~dp0"
php artisan config:clear
php artisan storage:link 2>nul
php artisan migrate:fresh --seed --force
if errorlevel 1 (
    echo Migrasi gagal. Periksa DB_PORT=3309 di file .env
    pause
    exit /b 1
)

echo.
echo Selesai. Database MySQL ^(port %MYSQL_PORT%^) siap dipakai.
pause
