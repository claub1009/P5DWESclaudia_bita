<?php
require_once __DIR__ . '/conexion.php';
class UsuarioModel{

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function getByUsername(string $username): ?array {
        $stmt = $this->db->prepare('SELECT * FROM usuario WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        return $stmt->fetch() ?: null;
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM usuario WHERE id_user = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array {
        return $this->db->query('SELECT id_user, username FROM usuario ORDER BY id_user')->fetchAll();
    }

    public function getRol(int $id): string {
    $stmt = $this->db->prepare('SELECT r.rolname FROM rol r JOIN user_rol ur ON ur.id_rol = r.id_rol WHERE ur.id_user = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetchColumn() ?: '';
}

    public function getRolesList() {
    return $this->db->query('SELECT * FROM rol')->fetchAll();
}

    public function create(string $username, string $hash): int {
        $this->db->prepare('INSERT INTO usuario (username, password) VALUES (:u, :h)') ->execute([':u' => $username, ':h' => $hash]);
        return (int) $this->db->lastInsertId();
    }

    public function updateUsername(int $id, string $username): void {
        $this->db->prepare('UPDATE usuario SET username = :u WHERE id_user = :id') ->execute([':u' => $username, ':id' => $id]);
    }

    public function updatePassword(int $id, string $hash): void {
        $this->db->prepare('UPDATE usuario SET password = :p WHERE id_user = :id') ->execute([':p' => $hash, ':id' => $id]);
    }

    public function setRol(int $id, int $idRol): void {
        $this->db->beginTransaction();
        $this->db->prepare('DELETE FROM user_rol WHERE id_user = :id')
                ->execute([':id' => $id]);
        $this->db->prepare('INSERT INTO user_rol (id_user, id_rol) VALUES (:u, :r)')
                ->execute([':u' => $id, ':r' => $idRol]);
        $this->db->commit();
    }

    public function delete(int $id): void {
        $this->db->prepare('DELETE FROM user_rol WHERE id_user = :id')->execute([':id' => $id]);
        $this->db->prepare('DELETE FROM usuario  WHERE id_user = :id')->execute([':id' => $id]);
    }

    public function hashearPasswords(): void {
    $usuarios = $this->db->query('SELECT id_user, password FROM usuario')->fetchAll();
    foreach ($usuarios as $u) {
        if (substr($u['password'], 0, 4) !== '$2y$') {
            $hash = password_hash($u['password'], PASSWORD_BCRYPT);
            $this->db->prepare('UPDATE usuario SET password = :h WHERE id_user = :id') ->execute([':h' => $hash, ':id' => $u['id_user']]);
        }
    }
}
}