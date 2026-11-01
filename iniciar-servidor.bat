@echo off
title El Placer de la Mascota - Servidor
chcp 65001 >nul
cls

echo ====================================================
echo   El Placer de la Mascota - Sistema Clinico
echo ====================================================
echo.

set PHP_EXE=php
where php >nul 2>&1
if %errorlevel% neq 0 (
    if exist "C:\xampp\php\php.exe" (
        set PHP_EXE=C:\xampp\php\php.exe
    ) else (
        echo [ERROR] No se encontro PHP en PATH ni en C:\xampp\php\php.exe
        echo Por favor, instala o inicia XAMPP.
        pause
        exit /b 1
    )
)

echo [OK] PHP detectado: %PHP_EXE%
echo [INFO] Iniciando servidor en http://127.0.0.1:8099 ...
echo [INFO] Para detener el servidor, presiona Ctrl + C
echo.

start http://127.0.0.1:8099/

"%PHP_EXE%" -S 127.0.0.1:8099 -t public public/router.php
pause

