@echo off
title Catatan Real Tambun - Laravel + SQL Server
echo ====================================================================
echo   CATATAN REAL TAMBUN - LARAVEL 12 + SQL (MariaDB/MySQL)
echo ====================================================================
echo   Membuka aplikasi di: http://127.0.0.1:8001
echo ====================================================================
start "" "http://127.0.0.1:8001"
php artisan serve --host=127.0.0.1 --port=8001
pause
