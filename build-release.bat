@echo off
cd /d "%~dp0"
if not exist cvstudio (echo Hay chay CHAY.bat truoc. & pause & exit /b 1)
if exist cvstudio-release.zip del cvstudio-release.zip
tar -a -cf cvstudio-release.zip --exclude=vendor --exclude=node_modules --exclude=.env --exclude=.installed --exclude=*.sqlite --exclude=storage/logs/*.log -C cvstudio . || (echo That bai. & pause & exit /b 1)
echo Da tao cvstudio-release.zip (khong gom vendor, .env). Xem DEPLOY.md de dua len hosting.
pause
