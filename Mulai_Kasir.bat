@echo off
title 🚀 Kasir Lunar - Server
echo.
echo ====================================
echo    🚀 KASIR LUNAR PORTABLE
echo ====================================
echo.
echo [1] Memeriksa PHP...
if not exist "php\php.exe" (
    echo [X] Error: PHP tidak ditemukan!
    pause
    exit
)
echo [✓] PHP ditemukan!
echo.

echo [2] Menyiapkan server...
timeout /t 1 >nul
echo.
echo ====================================
echo   Server berjalan di:
echo   👉 Aplikasi: http://localhost:8000/app/
echo   👉 Adminer:  http://localhost:8000/adminer/
echo ====================================
echo.
echo [✓] Server aktif!
echo     Tekan Ctrl+C untuk menghentikan
echo.
echo ⏳ Membuka Adminer otomatis...

timeout /t 2 >nul
start http://localhost:8000/adminer/

php\php.exe -S localhost:8000

pause