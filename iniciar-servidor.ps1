# Script de inicio para PowerShell
Write-Host "====================================================" -ForegroundColor Cyan
Write-Host "  El Placer de la Mascota - Servidor de Desarrollo  " -ForegroundColor Green
Write-Host "====================================================" -ForegroundColor Cyan

$phpBin = "php"
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    if (Test-Path "C:\xampp\php\php.exe") {
        $phpBin = "C:\xampp\php\php.exe"
    } else {
        Write-Host "[ERROR] No se encontró PHP ni en PATH ni en C:\xampp\php\php.exe" -ForegroundColor Red
        Exit 1
    }
}

$url = "http://127.0.0.1:8099/"
Write-Host "[OK] PHP detectado: $phpBin" -ForegroundColor Green
Write-Host "[INFO] Iniciando servidor en $url" -ForegroundColor Yellow
Write-Host "[INFO] Presiona Ctrl + C para detener el servidor.`n" -ForegroundColor DarkGray

Start-Process $url
& $phpBin -S 127.0.0.1:8099 -t public public/router.php

