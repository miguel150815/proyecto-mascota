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

    public function emailExists(string $email): bool
    {
        $statement = $this->db->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        return $statement->fetchColumn() !== false;
    }

    public function cedulaExists(string $cedula): bool
    {
        $statement = $this->db->prepare('SELECT id FROM tutores WHERE cedula = :cedula LIMIT 1');
        $statement->execute(['cedula' => $cedula]);
        return $statement->fetchColumn() !== false;
    }

    /**
     * Registra un nuevo usuario con rol de cliente (tutor) y su perfil asociado.
     *
     * @throws InvalidArgumentException
     */
    public function registrarCliente(
        string $nombre,
        string $email,
        string $password,
        string $cedula,
        ?string $telefono = null,
        ?string $direccion = null
    ): array {
        if ($this->emailExists($email)) {
            throw new InvalidArgumentException('El correo electrónico ya está registrado.');
        }

        if ($this->cedulaExists($cedula)) {
            throw new InvalidArgumentException('El número de cédula ya está registrado.');
        }

        $this->db->beginTransaction();

        try {
            // Generar nombre de usuario único basado en el email
            $baseUsername = strtolower(explode('@', $email)[0]);
            $username = preg_replace('/[^a-z0-9_]/', '', $baseUsername);
            if (strlen($username) < 3) {
                $username = 'usuario_' . bin2hex(random_bytes(3));
            }

            // Verificar si el usuario ya existe y agregar sufijo si es necesario
            $checkUser = $this->db->prepare('SELECT id FROM usuarios WHERE usuario = :u LIMIT 1');
            $checkUser->execute(['u' => $username]);
            if ($checkUser->fetchColumn() !== false) {
                $username .= '_' . random_int(100, 999);
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // rol_id = 3 (cliente)
            $stmtUser = $this->db->prepare(
                'INSERT INTO usuarios (rol_id, nombre, usuario, email, password_hash, telefono, activo)
                 VALUES (3, :nombre, :usuario, :email, :password_hash, :telefono, 1)'
            );
            $stmtUser->execute([
                'nombre'        => $nombre,
                'usuario'       => $username,
                'email'         => $email,
                'password_hash' => $passwordHash,
                'telefono'      => $telefono,
            ]);

            $userId = (int) $this->db->lastInsertId();

            $stmtTutor = $this->db->prepare(
                'INSERT INTO tutores (usuario_id, cedula, direccion)
                 VALUES (:usuario_id, :cedula, :direccion)'
            );
            $stmtTutor->execute([
                'usuario_id' => $userId,
                'cedula'     => $cedula,
                'direccion'  => $direccion,
            ]);

            $this->db->commit();

            return [
                'id'       => $userId,
                'nombre'   => $nombre,
                'email'    => $email,
                'usuario'  => $username,
                'rol'      => 'cliente',
                'rol_id'   => 3,
                'role_id'  => 3,
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
