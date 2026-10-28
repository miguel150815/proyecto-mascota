<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

$user = require_api_auth(['cliente']);

$repository = new ClienteRepository(db());

json_ok($repository->resumen((int) $user['id']));
