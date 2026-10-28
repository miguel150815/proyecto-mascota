<?php
declare(strict_types=1);

final class UsuarioRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function findByLogin(string $identifier): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, u.rol_id, u.nombre, u.usuario, u.email, u.password_hash, u.activo, r.nombre AS rol
             FROM usuarios u
             INNER JOIN roles r ON r.id = u.rol_id
             WHERE u.email = :email OR u.usuario = :usuario
             LIMIT 1'
        );

        $statement->execute([
            'email'   => $identifier,
            'usuario' => $identifier,
        ]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, u.rol_id, u.nombre, u.usuario, u.email, u.telefono, u.activo, r.nombre AS rol
             FROM usuarios u
             INNER JOIN roles r ON r.id = u.rol_id
             WHERE u.id = :id
             LIMIT 1'
        );

        $statement->execute(['id' => $id]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    public function markLogin(int $id): void
    {
        $statement = $this->db->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function updatePasswordHash(int $id, string $hash): void
    {
        $statement = $this->db->prepare('UPDATE usuarios SET password_hash = :hash WHERE id = :id');
        $statement->execute(['hash' => $hash, 'id' => $id]);
    }
}
