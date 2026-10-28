<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('POST');
require_csrf();

$user = auth_user();

if ($user !== null) {
    audit_log('logout', 'usuarios', (int) $user['id']);
}

auth_logout();

json_ok([
    'redirect' => url('index.php'),
]);
