@echo off
cd /d "%~dp0"
if not exist .env copy .env.example .env
php creer_base.php || goto erreur
findstr /b /c:"APP_KEY=base64" .env >nul || php artisan key:generate || goto erreur
php artisan migrate:fresh --seed --force || goto erreur
echo.
echo Installation terminee. Lancez lancer.bat
pause
exit /b 0
:erreur
echo.
echo L installation a echoue. Lisez le message ci-dessus et le README.
pause
exit /b 1
