<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('POST');
require_csrf();

$data = read_json_body();

$identifier = sanitize_text($data['identifier'] ?? '', 150);
$password = (string) ($data['password'] ?? '');
$role = sanitize_text($data['role'] ?? '', 20);

$errors = [];

if ($identifier === '') {
    $errors['identifier'] = 'Ingresa tu correo o usuario.';
}

if (strlen($password) < 8) {
    $errors['password'] = 'La contraseña debe tener al menos 8 caracteres.';
}

if (!in_array($role, ['cliente', 'especialista', 'admin'], true)) {
    $errors['role'] = 'Selecciona un tipo de acceso válido.';
}

if ($errors !== []) {
    json_error('Revisa los datos del formulario.', 422, $errors);
}

$attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'until' => 0];

if ((int) $attempts['until'] > time()) {
    $remaining = (int) ceil(((int) $attempts['until'] - time()) / 60);
    json_error("Demasiados intentos fallidos. Intenta de nuevo en {$remaining} minuto(s).", 429);
}

$repository = new UsuarioRepository(db());
$user = $repository->findByLogin($identifier);

$validPassword = $user !== null && password_verify($password, $user['password_hash']);

if (!$validPassword) {
    $count = (int) $attempts['count'] + 1;
    $_SESSION['login_attempts'] = [
        'count' => $count,
        'until' => $count >= 5 ? time() + 900 : 0,
    ];

    audit_log('login_fallido', 'usuarios', $user ? (int) $user['id'] : null, null);

    // Retardo constante para dificultar ataques de enumeración de usuarios.
    usleep(350000);

    json_error('Credenciales incorrectas.', 401);
}

if ((int) $user['activo'] !== 1) {
    json_error('La cuenta está desactivada. Contacta a la clínica.', 403);
}

if ($user['rol'] !== $role) {
    audit_log('login_rol_incorrecto', 'usuarios', (int) $user['id'], null);
    json_error('Esta cuenta no tiene acceso al portal seleccionado.', 403);
}

if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    $repository->updatePasswordHash((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
}

unset($_SESSION['login_attempts']);

auth_login($user);
$repository->markLogin((int) $user['id']);
audit_log('login', 'usuarios', (int) $user['id']);

json_ok([
    'user'     => auth_user(),
    'redirect' => auth_home_for_role($user['rol']),
    'csrf'     => csrf_token(),
]);
