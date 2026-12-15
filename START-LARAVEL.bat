@echo off
cd /d "%~dp0nexora-app"
php artisan serve --host=0.0.0.0 --port=8000
pause
