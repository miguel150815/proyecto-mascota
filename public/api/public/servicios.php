<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_method('GET');

$repository = new ServicioRepository(db());
$groups = $repository->gruposParaLanding();

$flat = [];
foreach ($groups as $group) {
    foreach ($group['items'] as $item) {
        $flat[] = [
            'id'               => $item['id'],
            'nombre'           => $item['title'],
            'categoria'        => $group['id'] === 'servicios-esteticos' ? 'estetico' : 'medico',
            'duracion_minutos' => $item['duration'],
            'precio_usd'       => $item['price'],
        ];
    }
}

json_ok([
    'groups'  => $groups,
    'items'   => $flat,
]);
