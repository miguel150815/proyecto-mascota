<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('POST');
require_csrf();

$data = read_json_body();

$nombre = sanitize_text($data['nombre'] ?? '', 120);
$email = trim(filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL));
$cedula = strtoupper(sanitize_text($data['cedula'] ?? '', 20));
$telefono = sanitize_text($data['telefono'] ?? '', 25);
$direccion = sanitize_text($data['direccion'] ?? '', 255);
$password = (string) ($data['password'] ?? '');

$errors = [];

if (mb_strlen($nombre) < 3) {
    $errors['nombre'] = 'El nombre completo debe tener al menos 3 caracteres.';
}

if (!is_valid_email($email)) {
    $errors['email'] = 'Ingresa un correo electrónico válido.';
}

if (mb_strlen($cedula) < 5) {
    $errors['cedula'] = 'Ingresa un número de cédula válido (ej. V-12345678).';
}

if (strlen($password) < 8) {
    $errors['password'] = 'La contraseña debe contener al menos 8 caracteres.';
}

if ($errors !== []) {
    json_error('Revisa los datos del formulario.', 422, $errors);
}

$repository = new UsuarioRepository(db());

try {
    $user = $repository->registrarCliente(
        $nombre,
        $email,
        $password,
        $cedula,
        $telefono !== '' ? $telefono : null,
        $direccion !== '' ? $direccion : null
    );
} catch (InvalidArgumentException $e) {
    json_error($e->getMessage(), 422);
} catch (Throwable $e) {
    error_log('[REGISTRO] ' . $e->getMessage());
    json_error('Ocurrió un error al procesar el registro.', 500);
}

auth_login($user);
$repository->markLogin((int) $user['id']);
audit_log('registro_cliente', 'usuarios', (int) $user['id']);

json_ok([
    'user'     => auth_user(),
    'redirect' => auth_home_for_role('cliente'),
    'csrf'     => csrf_token(),
], 201);

