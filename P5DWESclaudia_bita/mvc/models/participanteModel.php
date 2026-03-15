<?php
require_once __DIR__ . '/conexion.php';
class ParticipanteModel {

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }
    public function getByCod(int $cod): ?array {
        $stmt = $this->db->prepare('SELECT * FROM participante WHERE cod_participante = :cod LIMIT 1');
        $stmt->execute([':cod' => $cod]);
        return $stmt->fetch() ?: null;
    }
 
    public function count(): int {
        return (int) $this->db->query('SELECT COUNT(*) FROM participante')->fetchColumn();
    }
 
    public function getAll(): array {
        return $this->db->query('SELECT * FROM participante ORDER BY cod_participante')->fetchAll();
    }
 
    public function getEstadoCuestionarios(int $cod): array {
        $estado = [];
        foreach (['actividad', 'alimentacion', 'antropometrico', 'sueno'] as $tabla) {
            $cont = $this->db->prepare("SELECT COUNT(*) FROM `{$tabla}` WHERE cod_participante = :cod");
            $cont->execute([':cod' => $cod]);
            $estado[$tabla] = (bool) $cont->fetchColumn();
        }
        return $estado;
    }
 
    public function getParticipantes(): array {
        return $this->db->query(
            'SELECT cod_participante, centro_educativo, familia_profesional, edad, sexo
            FROM participante
            ORDER BY cod_participante'
        )->fetchAll();
    }

    public function createCodigo(int $cod): bool {
    $stmt = $this->db->prepare(
        'INSERT INTO participante (cod_participante) VALUES (:cod)'
    );
    return $stmt->execute([':cod' => $cod]);
}

public function updateDatos(array $data): bool {
    $stmt = $this->db->prepare(
        'UPDATE participante SET centro_educativo = :centro,
         familia_profesional = :familia, edad = :edad, sexo = :sexo
         WHERE cod_participante = :cod'
    );
    return $stmt->execute([
        ':cod'     => $data['cod_participante'],
        ':centro'  => $data['centro_educativo'],
        ':familia' => $data['familia_profesional'],
        ':edad'    => $data['edad'],
        ':sexo'    => $data['sexo']]);
}
}