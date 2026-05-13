@echo off
echo ========================================
echo NETTOYAGE DU CACHE LARAVEL
echo ========================================
echo.

echo [1/5] Nettoyage du cache de configuration...
php artisan config:clear
echo.

echo [2/5] Nettoyage du cache des routes...
php artisan route:clear
echo.

echo [3/5] Nettoyage du cache des vues...
php artisan view:clear
echo.

echo [4/5] Nettoyage du cache de l'application...
php artisan cache:clear
echo.

echo [5/5] Optimisation de l'autoloader...
composer dump-autoload
echo.

echo ========================================
echo NETTOYAGE TERMINE!
echo ========================================
echo.
echo Le cache a ete nettoye avec succes.
echo.
pause
