<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

require_api_auth(['admin']);

$repository = new AdminRepository(db());

json_ok($repository->resumen());
