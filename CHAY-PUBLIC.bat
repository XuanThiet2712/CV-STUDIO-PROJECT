@echo off
cd /d "%~dp0"
set "PATH=%~dp0php;%PATH%"
if not exist cvstudio\.installed (echo Hay chay CHAY.bat it nhat mot lan truoc. & pause & exit /b 1)

if not exist cloudflared.exe (
    echo Dang tai cloudflared...
    curl -fL -o cloudflared.exe https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-windows-amd64.exe || (echo Tai that bai. & pause & exit /b 1)
)

php public-mode.php on || exit /b 1
cd cvstudio
php artisan migrate --seed --force
start "CV Studio server" /min php artisan serve --host=127.0.0.1 --port=8000
cd ..

echo.
echo ================================================================
echo  Tim dong co chu trycloudflare.com ben duoi, do la link cong khai.
echo  Gui link do cho nguoi khac. Dong cua so nay de ngung chia se.
echo  Nho: may ban phai bat, va link doi moi lan chay.
echo ================================================================
echo.
cloudflared.exe tunnel --url http://127.0.0.1:8000

php public-mode.php off
taskkill /FI "WINDOWTITLE eq CV Studio server*" /T /F >nul 2>nul
pause
