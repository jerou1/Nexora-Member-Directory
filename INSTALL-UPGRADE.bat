@echo off
cd /d "%~dp0"
cd nexora-app
call composer require laravel/sanctum
if errorlevel 1 goto fail
call php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
if errorlevel 1 goto fail
call php artisan migrate
if errorlevel 1 goto fail
call php artisan config:clear
cd ..\nexora-mobile
call npx expo install expo-secure-store
if errorlevel 1 goto fail
echo Upgrade dependencies installed. Check routes and test before building APK.
pause
exit /b 0
:fail
echo Installation failed. Do not reset database. Send screenshot.
pause
exit /b 1
