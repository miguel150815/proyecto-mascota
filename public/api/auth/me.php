<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

$user = auth_user();

if ($user === null) {
    json_error('No hay una sesión activa.', 401);
}

json_ok([
    'user' => $user,
    'csrf' => csrf_token(),
]);
