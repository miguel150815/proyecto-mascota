<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

$repository = new EspecialistaRepository(db());

$doctors = array_map(static function (array $row): array {
    return [
        'id'           => (int) $row['id'],
        'nombre'       => $row['nombre'],
        'especialidad' => $row['especialidad'],
        'biografia'    => $row['biografia'],
        'foto_url'     => $row['foto_url'],
        'etiquetas'    => array_values(array_filter(array_map('trim', explode(',', (string) $row['etiquetas'])))),
        'estado'       => $row['estado'],
    ];
}, $repository->activos());

json_ok(['especialistas' => $doctors]);
