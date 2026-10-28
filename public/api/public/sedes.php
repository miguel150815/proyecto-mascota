<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

$statement = db()->query(
    'SELECT id, nombre, direccion, telefono
     FROM sedes
     WHERE activa = 1
     ORDER BY id ASC'
);

json_ok(['sedes' => $statement->fetchAll()]);
