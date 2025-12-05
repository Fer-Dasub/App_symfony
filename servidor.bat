@echo off
REM Script para iniciar el servidor Symfony con XAMPP's PHP

echo Iniciando servidor Symfony en http://localhost:8000
echo Presiona Ctrl+C para detener el servidor

C:\xampp\php\php.exe -S localhost:8000 -t public public\router.php

