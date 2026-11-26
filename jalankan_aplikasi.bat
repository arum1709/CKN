@echo off
title Menjalankan Sistem CV Cepat Kirim Nusantara
echo ==============================================================
echo    MENJALANKAN SISTEM INFORMASI MANAJEMEN GUDANG & LOGISTIK
echo                   CV CEPAT KIRIM NUSANTARA
echo ==============================================================
echo.

:: 1. Memeriksa apakah MySQL XAMPP sedang berjalan
netstat -ano | findstr :3306 >nul
if %ERRORLEVEL% NEQ 0 (
    echo [INFO] Menyalakan database MySQL XAMPP di background...
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        start "" /b "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
        timeout /t 2 >nul
    )
) else (
    echo [OK] Database MySQL sudah aktif di port 3306.
)

echo.
echo [INFO] Membuka server aplikasi di http://127.0.0.1:8000 ...
echo [INFO] Browser otomatis akan terbuka ke halaman Login.
echo.

cd /d "%~dp0"

:: Buka browser otomatis setelah jeda singkat
start "" http://127.0.0.1:8000/login

:: Jalankan server Laravel
php artisan serve --port=8000
pause
