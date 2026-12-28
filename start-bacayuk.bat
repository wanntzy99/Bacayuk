@echo off
title BacaYuk Dual-Port Server
echo Menjalankan Server Pembeli (Port 8000) dan Admin (Port 8001)...
start "BacaYuk - User (8000)" cmd /k "C:\xampp\php\php.exe artisan serve --port=8000"
start "BacaYuk - Admin (8001)" cmd /k "C:\xampp\php\php.exe artisan serve --port=8001"