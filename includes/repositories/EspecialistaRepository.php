<?php
declare(strict_types=1);

final class EspecialistaRepository
{
    private const STATUS_LABELS = [
        'disponible'  => 'Disponible para citas',
        'en_consulta' => 'En consulta',
        'quirofano'   => 'Quirófano activo',
        'inactivo'    => 'Inactivo',
    ];

    public function __construct(private readonly PDO $db)
    {
    }

    public function activos(): array
    {
        $statement = $this->db->query(
            "SELECT e.id, e.especialidad, e.biografia, e.foto_url, e.etiquetas, e.estado,
                    u.nombre, u.email
             FROM especialistas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE u.activo = 1 AND e.estado <> 'inactivo'
             ORDER BY e.id ASC"
        );

        return $statement->fetchAll();
    }

    /**
     * Estructura que consume includes/components/doctor-card.php.
     */
    public function paraLanding(): array
    {
        return array_map(static function (array $row): array {
            return [
                'id'          => (int) $row['id'],
                'name'        => $row['nombre'],
                'specialty'   => $row['especialidad'],
                'description' => $row['biografia'] ?? '',
                'image'       => $row['foto_url'] ?? '',
                'tags'        => array_values(array_filter(array_map('trim', explode(',', (string) $row['etiquetas'])))),
                'status'      => self::STATUS_LABELS[$row['estado']] ?? $row['estado'],
            ];
        }, $this->activos());
    }
}
