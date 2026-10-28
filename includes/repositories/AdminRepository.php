<?php
declare(strict_types=1);

final class AdminRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function resumen(): array
    {
        return [
            'stats'    => $this->stats(),
            'agenda'   => $this->agendaHoy(),
            'alertas'  => $this->alertasVacunas(),
            'pacientes' => $this->pacientesRecientes(),
        ];
    }

    private function stats(): array
    {
        $citasHoy = (int) $this->db->query(
            "SELECT COUNT(*) FROM citas
             WHERE DATE(fecha_hora) = CURDATE()
               AND estado NOT IN ('cancelada', 'no_asistio')"
        )->fetchColumn();

        $pacientes = (int) $this->db->query(
            'SELECT COUNT(*) FROM mascotas WHERE activo = 1'
        )->fetchColumn();

        $vacunasAlerta = (int) $this->db->query(
            'SELECT COUNT(*) FROM vacunaciones
             WHERE proximo_refuerzo IS NOT NULL
               AND proximo_refuerzo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)'
        )->fetchColumn();

        $especialistas = (int) $this->db->query(
            "SELECT COUNT(*) FROM especialistas WHERE estado <> 'inactivo'"
        )->fetchColumn();

        $vacunasMes = (int) $this->db->query(
            "SELECT COUNT(*) FROM vacunaciones
             WHERE fecha_aplicacion >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"
        )->fetchColumn();

        return [
            'citas_hoy'        => $citasHoy,
            'pacientes'        => $pacientes,
            'vacunas_alerta'   => $vacunasAlerta,
            'especialistas'    => $especialistas,
            'vacunas_mes'      => $vacunasMes,
        ];
    }

    private function agendaHoy(): array
    {
        $statement = $this->db->query(
            "SELECT c.id, c.fecha_hora, c.duracion_minutos, c.estado, c.motivo,
                    m.id AS mascota_id, m.nombre AS mascota, m.especie, m.foto_url,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono,
                    s.nombre AS servicio,
                    COALESCE(eu.nombre, 'Por asignar') AS especialista,
                    sd.nombre AS sede
             FROM citas c
             INNER JOIN mascotas m ON m.id = c.mascota_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             INNER JOIN servicios s ON s.id = c.servicio_id
             INNER JOIN sedes sd ON sd.id = c.sede_id
             LEFT JOIN especialistas e ON e.id = c.especialista_id
             LEFT JOIN usuarios eu ON eu.id = e.usuario_id
             WHERE DATE(c.fecha_hora) = CURDATE()
             ORDER BY c.fecha_hora ASC"
        );

        return $statement->fetchAll();
    }

    private function alertasVacunas(): array
    {
        $statement = $this->db->query(
            "SELECT va.id, va.proximo_refuerzo,
                    DATEDIFF(va.proximo_refuerzo, CURDATE()) AS dias,
                    m.nombre AS mascota, m.especie,
                    v.nombre AS vacuna,
                    tu.nombre AS tutor, tu.telefono AS tutor_telefono
             FROM vacunaciones va
             INNER JOIN mascotas m ON m.id = va.mascota_id
             INNER JOIN vacunas v ON v.id = va.vacuna_id
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             WHERE va.proximo_refuerzo IS NOT NULL
               AND va.proximo_refuerzo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
             ORDER BY va.proximo_refuerzo ASC
             LIMIT 8"
        );

        return $statement->fetchAll();
    }

    private function pacientesRecientes(): array
    {
        $statement = $this->db->query(
            "SELECT m.id, m.nombre, m.especie, m.raza, m.fecha_nacimiento, m.created_at,
                    tu.nombre AS tutor
             FROM mascotas m
             INNER JOIN tutores t ON t.id = m.tutor_id
             INNER JOIN usuarios tu ON tu.id = t.usuario_id
             WHERE m.activo = 1
             ORDER BY m.created_at DESC, m.id DESC
             LIMIT 6"
        );

        return $statement->fetchAll();
    }
}
