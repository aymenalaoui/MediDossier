@echo off
setlocal
cd /d "%~dp0"
set "LOG=%~dp0MediDossier_journal.txt"
set "APP=%~dp0."
set "XAMPP="
for %%d in (C D E F) do for %%p in (xampp XAMPP\xampp "Program Files\xampp" "Program Files (x86)\xampp") do if not defined XAMPP if exist "%%d:\%%~p\php\php.exe" set "XAMPP=%%d:\%%~p"
echo Demarrage de MediDossier...
echo --- demarrage %date% %time% > "%LOG%"

if not defined XAMPP (
  echo ERREUR XAMPP introuvable>>"%LOG%"
  reg query "HKLM\SOFTWARE\xampp" >>"%LOG%" 2>&1
  reg query "HKLM\SOFTWARE\WOW6432Node\xampp" >>"%LOG%" 2>&1
  where php >>"%LOG%" 2>&1
  goto erreur
)
echo XAMPP : %XAMPP%>>"%LOG%"
set "PATH=%XAMPP%\php;%PATH%"
php -r "echo 'PHP '.PHP_VERSION.PHP_EOL; exit(PHP_VERSION_ID>=80200?0:1);" >>"%LOG%" 2>&1 || ( echo ERREUR PHP 8.2 minimum>>"%LOG%" & goto erreur )

tasklist /fi "imagename eq mysqld.exe" | find /i "mysqld.exe" >nul
if errorlevel 1 (
  echo Demarrage de MySQL>>"%LOG%"
  start "MySQL - ne pas fermer" /min "%XAMPP%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP%\mysql\bin\my.ini" --standalone
  ping -n 9 127.0.0.1 >nul
)

:installer
cd /d "%APP%"
if exist installe.ok goto lancer
echo Installation de la base de donnees...
if not exist .env copy .env.example .env >>"%LOG%"
php creer_base.php >>"%LOG%" 2>&1 || goto erreur
php artisan key:generate --force --no-ansi >>"%LOG%" 2>&1 || goto erreur
php artisan migrate --seed --force --no-ansi >>"%LOG%" 2>&1 || goto erreur
echo ok> installe.ok

:lancer
echo PRET>>"%LOG%"
echo.
echo Application : http://127.0.0.1:8000
echo Gardez cette fenetre ouverte.
start "" http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000
echo Serveur arrete>>"%LOG%"
pause
exit /b 0

:erreur
echo ECHEC>>"%LOG%"
echo.
echo Une erreur est survenue. Voir MediDossier_journal.txt
pause
exit /b 1
