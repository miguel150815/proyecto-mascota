<?php
declare(strict_types=1);

/**
 * Router para el servidor embebido de PHP.
 *
 * Uso:
 *   php -S 127.0.0.1:8099 -t public public/router.php
 *
 * Permite consumir endpoints limpios (api/auth/login) sin extensión .php.
 * Bajo Apache este archivo no se ejecuta: el rewrite vive en public/.htaccess.
 */

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$root = realpath(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);
$target = realpath(__DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path));

if ($target !== false && str_starts_with($target, $root)) {
    if (is_file($target)) {
        return false;
    }

    if (is_dir($target) && is_file($target . DIRECTORY_SEPARATOR . 'index.php')) {
        require $target . DIRECTORY_SEPARATOR . 'index.php';
        return true;
    }
}

$phpTarget = realpath(__DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path) . '.php');

if (!pathinfo($path, PATHINFO_EXTENSION)
    && $phpTarget !== false
    && str_starts_with($phpTarget, $root)
    && is_file($phpTarget)) {
    require $phpTarget;
    return true;
}

return false;
