<?php
declare(strict_types=1);

/**
 * Sesión, autenticación, CSRF y auditoría.
 */

auth_bootstrap();

function auth_bootstrap(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => APP_ENV === 'production',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('EPM_SESSION');
    session_start();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/**
 * @return array{id:int,nombre:string,email:string,rol:string,role_id:int}|null
 */
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function auth_login(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id'      => (int) $user['id'],
        'nombre'  => (string) $user['nombre'],
        'email'   => (string) $user['email'],
        'rol'     => (string) $user['rol'],
        'role_id' => (int) $user['rol_id'],
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function auth_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

/**
 * Redirige al login conservando una marca para abrir el modal.
 */
function auth_require_login(string $redirect = 'index.php?login=1'): void
{
    if (!auth_check()) {
        header('Location: ' . url($redirect));
        exit;
    }
}

/**
 * Exige uno de los roles indicados. Redirige a la página correcta si el rol
 * no coincide, evitando bucles de redirección.
 */
function auth_require_role(array $roles): void
{
    if (!auth_check()) {
        auth_require_login();
    }

    if (!in_array(auth_user()['rol'], $roles, true)) {
        header('Location: ' . auth_home_for_role(auth_user()['rol']));
        exit;
    }
}

function auth_home_for_role(?string $role): string
{
    return match ($role) {
        'admin'        => url('admin.php'),
        'especialista' => url('especialista.php'),
        'cliente'      => url('cliente.php'),
        default        => url('index.php'),
    };
}

function csrf_token(): string
{
    return (string) ($_SESSION['csrf_token'] ?? '');
}

function csrf_validate(?string $token): bool
{
    $expected = $_SESSION['csrf_token'] ?? '';

    return is_string($token) && $expected !== '' && hash_equals($expected, $token);
}

/**
 * Registra un evento de seguridad. No interrumpe el flujo si falla.
 */
function audit_log(string $action, ?string $entity = null, ?int $entityId = null, ?int $userId = null): void
{
    try {
        $statement = db()->prepare(
            'INSERT INTO auditoria (usuario_id, accion, entidad, entidad_id, ip, user_agent)
             VALUES (:usuario_id, :accion, :entidad, :entidad_id, :ip, :user_agent)'
        );

        $statement->execute([
            'usuario_id' => $userId ?? (auth_user()['id'] ?? null),
            'accion'     => substr($action, 0, 60),
            'entidad'    => $entity !== null ? substr($entity, 0, 60) : null,
            'entidad_id' => $entityId,
            'ip'         => client_ip(),
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'desconocido', 0, 255),
        ]);
    } catch (Throwable $exception) {
        error_log('[AUDIT] ' . $exception->getMessage());
    }
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}
