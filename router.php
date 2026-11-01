<?php
declare(strict_types=1);

/**
 * Router raíz para el servidor embebido de PHP.
 *
 * Permite iniciar el servidor directamente desde la raíz del proyecto con:
 *   php -S localhost:8000 router.php
 * o
 *   php -S 127.0.0.1:8099 -t public public/router.php
 */

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$root = realpath(__DIR__ . '/public');
if ($root === false) {
    http_response_code(500);
    echo "Carpeta 'public' no encontrada.";
    exit;
}

// Normalizar la ruta solicitada
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);

// Si la URL viene prefijada con /public, normalizarla
if (str_starts_with($path, '/public/')) {
    $path = substr($path, 7) ?: '/';
} elseif ($path === '/public') {
    $path = '/';
}

// Asegurar que DOCUMENT_ROOT apunte a public
$_SERVER['DOCUMENT_ROOT'] = $root;

// 1. Archivo estático existente en public/ (css, js, imágenes, etc.)
$staticTarget = realpath($root . str_replace('/', DIRECTORY_SEPARATOR, $path));
if ($staticTarget !== false && str_starts_with($staticTarget, $root) && is_file($staticTarget)) {
    $ext = strtolower(pathinfo($staticTarget, PATHINFO_EXTENSION));

    // Si es un archivo .php estático directo (ej: cliente.php)
    if ($ext === 'php') {
        chdir($root);
        require $staticTarget;
        return true;
    }

    $mimes = [
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'json'  => 'application/json; charset=UTF-8',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'webp'  => 'image/webp',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
    ];

    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    header('Content-Length: ' . (string) filesize($staticTarget));
    readfile($staticTarget);
    return true;
}

// 2. Ruta limpia a script PHP (ej: /cliente, /admin, /api/auth/login)
$phpTarget = realpath($root . str_replace('/', DIRECTORY_SEPARATOR, $path) . '.php');
if (!pathinfo($path, PATHINFO_EXTENSION)
    && $phpTarget !== false
    && str_starts_with($phpTarget, $root)
    && is_file($phpTarget)) {
    chdir($root);
    require $phpTarget;
    return true;
}

// 3. Raíz o directorio con index.php
if ($path === '/' || is_dir($root . str_replace('/', DIRECTORY_SEPARATOR, $path))) {
    $indexFile = $root . DIRECTORY_SEPARATOR . 'index.php';
    if (is_file($indexFile)) {
        chdir($root);
        require $indexFile;
        return true;
    }
}

// 4. Si no se encuentra
http_response_code(404);
echo "404 Not Found";
return true;

