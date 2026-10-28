<?php
declare(strict_types=1);

final class ServicioRepository
{
    private const LINK_LABELS = [
        1 => 'Solicitar evaluación',
        2 => 'Consultar cirujano',
        3 => 'Agendar examen',
        4 => 'Ver pruebas',
        5 => 'Agendar turno',
        6 => 'Más información',
        7 => 'Apartar sesión',
        8 => 'Reservar peluquería',
        9 => 'Solicitar certificado',
    ];

    public function __construct(private readonly PDO $db)
    {
    }

    public function activos(): array
    {
        $statement = $this->db->query(
            "SELECT id, categoria, nombre, descripcion, etiqueta, badge, imagen_url,
                    precio_usd, duracion_minutos
             FROM servicios
             WHERE activo = 1
             ORDER BY categoria ASC, orden ASC, nombre ASC"
        );

        return $statement->fetchAll();
    }

    /**
     * Estructura que consume includes/components/service-card.php.
     */
    public function gruposParaLanding(): array
    {
        $meta = [
            'medico'   => ['id' => 'servicios-medicos', 'icon' => '🩺', 'title' => 'Área Médica y Especialidades'],
            'estetico' => ['id' => 'servicios-esteticos', 'icon' => '✂️', 'title' => 'Área Estética & Bienestar'],
        ];

        $groups = [];

        foreach ($this->activos() as $row) {
            $category = $row['categoria'];

            if (!isset($groups[$category])) {
                $groups[$category] = $meta[$category] + ['items' => []];
            }

            $groups[$category]['items'][] = [
                'id'            => (int) $row['id'],
                'title'         => $row['nombre'],
                'tag'           => $row['etiqueta'] ?: 'Servicio clínico',
                'badge'         => $row['badge'] ?: 'Clínico',
                'badge_variant' => $category === 'estetico' ? 'accent' : 'brand',
                'link_label'    => self::LINK_LABELS[(int) $row['id']] ?? 'Solicitar información',
                'description'   => $row['descripcion'] ?? '',
                'image'         => $row['imagen_url'] ?? '',
                'alt'           => $row['nombre'],
                'price'         => $row['precio_usd'],
                'duration'      => (int) $row['duracion_minutos'],
            ];
        }

        return array_values($groups);
    }
}
