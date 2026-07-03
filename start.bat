@echo off
title Menjalankan Aplikasi POS ^& Inventory
color 0B

echo ========================================================
echo   Aplikasi Kasir (POS) ^& Gudang (Inventory) Terintegrasi
echo   Tugas UAS Pemrograman - Kelas 3TI01
echo   - Adam Arias Jauhari (2322105018)
echo   - Aidil Ilham Werfete (2322105052)
echo   - Vicky Maulana Romadan (2322105049)
echo   - Hafidh Tazakka (2322105006)
echo ========================================================
echo.


echo.
:: 1. Install dependensi jika folder vendor belum ada
if not exist "vendor\" (
    echo [1/5] Menginstal dependensi Composer...
    call composer install
    echo.
) else (
    echo [1/5] Dependensi Composer sudah siap.
    echo.
)

:: 2. Setup .env jika belum ada
if not exist ".env" (
    echo [2/5] Membuat file konfigurasi .env...
    copy .env.example .env > nul
    echo.
) else (
    echo [2/5] File konfigurasi .env sudah ada.
    echo.
)

:: 3. Generate APP_KEY
echo [3/5] Menyiapkan Application Key...
call php artisan key:generate
echo.

:: 4. Buat Database Otomatis (Hanya jika pakai XAMPP)
echo [4/5] Membuat Database pos_inventory (jika belum ada)...
if exist "C:\xampp\mysql\bin\mysql.exe" (
    C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS pos_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >nul 2>nul
) else (
    echo [Info] Lokasi MySQL XAMPP tidak ditemukan, melewati auto-create database.
)
echo.

:: 5. Migrasi Database
echo [5/5] Mengecek dan memigrasi database...
call php artisan migrate --force
if %errorlevel% neq 0 (
    echo.
    color 0C
    echo [ERROR] Gagal memigrasi database! 
    echo Pastikan MySQL XAMPP sudah MENYALA dan database 'pos_inventory' sudah ada.
    echo Buka http://localhost/phpmyadmin untuk mengeceknya.
    echo.
    pause
    exit /b %errorlevel%
)
echo.

:: Selesai dan jalankan server
color 0A
echo ========================================================
echo   SEMUA PERSIAPAN SELESAI!
echo   Server Laravel akan segera dijalankan.
echo   Silakan buka browser dan akses: http://127.0.0.1:8000
echo ========================================================
echo.

call php artisan serve

pause
