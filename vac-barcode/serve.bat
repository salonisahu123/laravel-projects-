@echo off
title VAC Barcode Laravel Server

cd /d "E:\xampp\htdocs\vac-barcode"

php artisan serve --host=192.168.1.10 --port=8000

pause