<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/init.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Content-Security-Policy: default-src \'none\'; frame-ancestors \'none\'');
header('Cache-Control: no-store, max-age=0');

/**
 * @throws JsonException
 */
function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    exit;
}

function json_ok(mixed $data = null, int $status = 200): never
{
    json_response(['ok' => true, 'data' => $data], $status);
}

function json_error(string $message, int $status = 400, array $errors = []): never
{
    $payload = ['ok' => false, 'message' => $message];

    if ($errors !== []) {
        $payload['errors'] = $errors;
    }

    if (APP_DEBUG && $status >= 500) {
        $payload['debug'] = true;
    }

    json_response($payload, $status);
}

function require_method(string $method): void
{
    $expected = strtoupper($method);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== $expected) {
        header('Allow: ' . $expected);
        json_error('Método HTTP no permitido.', 405);
    }
}

/**
 * Lee y valida el cuerpo JSON de la petición.
 */
function read_json_body(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (!str_contains(strtolower($contentType), 'application/json')) {
        json_error('El cuerpo debe enviarse como application/json.', 415);
    }

    $raw = file_get_contents('php://input');

    if ($raw === false) {
        json_error('No se pudo leer el cuerpo de la petición.', 400);
    }

    if (strlen($raw) > 1_048_576) {
        json_error('La petición excede el tamaño permitido.', 413);
    }

    if (trim($raw) === '') {
        return [];
    }

    try {
        $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        json_error('El JSON enviado no es válido.', 400);
    }

    if (!is_array($decoded)) {
        json_error('El JSON debe ser un objeto.', 400);
    }

    return $decoded;
}

function require_csrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!csrf_validate($token)) {
        json_error('Token CSRF inválido o expirado. Recarga la página.', 419);
    }
}

/**
 * Protege un endpoint y devuelve el usuario autenticado.
 */
function require_api_auth(array $roles = []): array
{
    $user = auth_user();

    if ($user === null) {
        json_error('Tu sesión expiró. Inicia sesión nuevamente.', 401);
    }

    if ($roles !== [] && !in_array($user['rol'], $roles, true)) {
        json_error('No tienes permisos para realizar esta acción.', 403);
    }

    return $user;
}

set_exception_handler(static function (Throwable $exception): void {
    error_log(sprintf(
        '[API] %s en %s:%d',
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    if ($exception instanceof InvalidArgumentException) {
        json_error($exception->getMessage(), 422);
    }

    if ($exception instanceof PDOException) {
        json_error(
            APP_DEBUG ? 'Error de base de datos: ' . $exception->getMessage() : 'Error de base de datos.',
            500
        );
    }

    json_error(
        APP_DEBUG ? $exception->getMessage() : 'Error interno del servidor.',
        500
    );
});
