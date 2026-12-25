@echo off
cd /d "%~dp0"
echo Application : http://127.0.0.1:8000  (Ctrl+C pour arreter)
start "" http://127.0.0.1:8000
php artisan serve
pause
