@echo off
cd /d "%~dp0"
set "PATH=%~dp0php;%PATH%"
if not exist cvstudio\vendor (echo Hay chay CHAY.bat truoc. & pause & exit /b 1)
if not exist composer.phar (echo Thieu composer.phar, hay chay CHAY.bat truoc. & pause & exit /b 1)

if exist shared-build rmdir /S /Q shared-build
if exist cvstudio-hosting.zip del cvstudio-hosting.zip

echo [1/3] Sao chep ma nguon...
robocopy cvstudio shared-build /E /XD vendor node_modules .git tests logs /XF .env .installed *.sqlite phpunit.xml >nul
if errorlevel 8 (echo Sao chep that bai. & pause & exit /b 1)
mkdir shared-build\storage\logs
del /Q shared-build\bootstrap\cache\*.php >nul 2>nul

echo [2/3] Cai thu vien cho may chu (bo thu vien dev)...
cd shared-build
php ..\composer.phar install --no-dev --optimize-autoloader --no-interaction || (echo Cai thu vien that bai. & cd .. & pause & exit /b 1)
copy /Y ..\deploy\shared-hosting\index.php public\index.shared.php >nul

echo [3/3] Nen thanh cvstudio-hosting.zip...
tar -a -cf ..\cvstudio-hosting.zip . || (echo Nen that bai. & cd .. & pause & exit /b 1)
cd ..
rmdir /S /Q shared-build

echo.
echo Xong: cvstudio-hosting.zip. Xem muc "Hosting thuong" trong DEPLOY.md.
echo Dung luong:
for %%F in (cvstudio-hosting.zip) do echo   %%~zF byte
pause
