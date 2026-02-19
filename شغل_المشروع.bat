@echo off
echo Starting MFS22 Project...
echo Cleaning old cache...
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
echo.
echo Please visit: http://127.0.0.1:9000
echo.
echo Running manual server (more stable on this machine)...
php -S 127.0.0.1:9000 -t public
pause
