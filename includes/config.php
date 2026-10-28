<?php
declare(strict_types=1);

/**
 * Configuración global de la aplicación.
 *
 * Las credenciales se leen de variables de entorno o de un archivo .env local
 * (nunca versionado). Ver .env.example.
 */

/**
 * Carga un archivo .env sin dependencias externas.
 * No sobreescribe variables ya definidas en el entorno real.
 */
function load_env_file(string $path): void
{
    static $loaded = false;

    if ($loaded || !is_file($path)) {
        return;
    }

    $loaded = true;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);

        if ($key === '') {
            continue;
        }

        if ((str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

load_env_file(__DIR__ . '/../.env');

define('APP_NAME', 'El Placer de la Mascota');
define('APP_LEGAL_NAME', 'El Placer de la Mascota I, C.A.');
define('APP_TAGLINE', 'Salud Veterinaria Especializada');
define('APP_ENV', getenv('APP_ENV') ?: 'local');
define('APP_DEBUG', APP_ENV !== 'production');
define('APP_VERSION', '1.1.0');

/*
 * URL pública de la aplicación.
 * Prioridad: APP_URL → detección por DocumentRoot → raíz.
 */
$appUrl = getenv('APP_URL');

if ($appUrl === false || $appUrl === '') {
    $appUrl = '';
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    $publicDir = realpath(__DIR__ . '/../public');

    if ($documentRoot !== false && $publicDir !== false && str_starts_with($publicDir, $documentRoot)) {
        $appUrl = str_replace('\\', '/', substr($publicDir, strlen($documentRoot)));
    }
}

define('APP_URL', rtrim($appUrl, '/'));

/* Base de datos */
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'el_placer_mascota');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');
