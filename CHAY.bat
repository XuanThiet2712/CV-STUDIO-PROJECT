@echo off
cd /d "%~dp0"
set "PATH=%~dp0php;%PATH%"
if exist cvstudio\vendor\autoload.php if exist cvstudio\.installed goto update

if exist php\php.exe goto ini
echo [1/4] Dang tai PHP 8.4...
curl -fL -A "Mozilla/5.0" -o php.zip https://downloads.php.net/~windows/releases/latest/php-8.4-Win32-vs17-x64-latest.zip || goto fail
if not exist php mkdir php
tar -xf php.zip -C php || goto fail
del php.zip

:ini
copy /Y php\php.ini-development php\php.ini >nul || goto fail
>>php\php.ini echo extension_dir="%~dp0php\ext"
for %%E in (curl fileinfo mbstring openssl pdo_mysql pdo_sqlite sqlite3 zip) do >>php\php.ini echo extension=%%E
php -v || goto vcredist

echo [2/4] Dang tai Composer...
if not exist composer.phar curl -fL -o composer.phar https://getcomposer.org/download/latest-stable/composer.phar || goto fail

echo [3/4] Dang cai Laravel, vui long doi...
if exist cvstudio rmdir /S /Q cvstudio
php composer.phar create-project laravel/laravel cvstudio || goto fail
xcopy overlay cvstudio /E /Y /I >nul || goto fail

echo [4/4] Dang tao database...
php configure.php || goto fail
cd cvstudio
php artisan migrate --seed --force || goto fail
type nul > .installed
cd ..

:serve
php public-mode.php off
echo.
echo Mo trinh duyet: http://127.0.0.1:8000   (Nho Start MySQL trong XAMPP)
cd cvstudio
start "" http://127.0.0.1:8000
php artisan serve
pause
exit /b

:update
echo Dang cap nhat giao dien...
xcopy overlay cvstudio /E /Y /I >nul || goto fail
cd cvstudio
php artisan migrate --seed --force || goto fail
php artisan view:clear
cd ..
goto serve

:vcredist
echo PHP khong chay duoc. Cai file nay roi chay lai: https://aka.ms/vs/17/release/vc_redist.x64.exe
pause
exit /b 1

:fail
echo CAI DAT THAT BAI. Chup man hinh loi.
pause
exit /b 1
