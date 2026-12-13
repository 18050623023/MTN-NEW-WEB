@echo off
rem Menjalankan situs di jaringan Wi-Fi/LAN, supaya bisa dicoba dari HP.
title Majelis Tasbih Nusantara - uji coba Wi-Fi
setlocal
if "%PORT%"=="" set PORT=8080
where php >nul 2>nul || set "PATH=C:\xampp\php;%PATH%"
for /f %%i in ('powershell -NoProfile -Command "(Get-NetIPConfiguration | Where-Object IPv4DefaultGateway | Select-Object -First 1).IPv4Address.IPAddress"') do set IP=%%i
if "%IP%"=="" (
    echo Komputer belum tersambung ke jaringan Wi-Fi atau kabel LAN.
    pause
    exit /b 1
)
set APP_URL=http://%IP%:%PORT%
set APP_DEBUG=false
echo.
echo   Dari HP yang memakai Wi-Fi yang sama, buka:
echo.
echo       %APP_URL%
echo.
echo   Jendela ini jangan ditutup selama situs dipakai.
echo   Untuk berhenti, tekan Ctrl+C.
echo.
cd /d "%~dp0public"
php -S 0.0.0.0:%PORT% ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
pause
