@echo off
echo 🚀 Menyiapkan Kasir Lunar...
echo ⏳ Tolong jangan tutup jendela hitam ini! Biarin aja di background.
timeout /t 2 >nul

:: Buka Browser otomatis
start http://localhost:8000

:: Nyalain server PHP lokal ngarah ke folder "app"
php\php.exe -S localhost:8000 -t app\
pause