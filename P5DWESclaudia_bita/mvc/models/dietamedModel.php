<?php
require_once __DIR__ . '/conexion.php';
class DietamedModel {

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

 public function existe(int $cod): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM alimentacion WHERE cod_participante = :cod');
        $stmt->execute([':cod' => $cod]);
        return (bool) $stmt->fetchColumn();
    }
 
    public function guardar(array $datos): bool {
        $campos  = '';
        $valores = '';
        for ($i = 1; $i <= 14; $i++) {
            $campos  .= ($i > 1 ?', ' :'') . "Ali$i";  
            $valores .= ($i > 1 ? ', ':'') . ":ali$i";
        }
        $stmt = $this->db->prepare("INSERT INTO alimentacion (cod_participante, {$campos}) VALUES (:cod, {$valores})");
        $parametros = [':cod' => $datos['cod_participante']];
        for ($i = 1; $i <= 14; $i++) $parametros[":ali$i"] = $datos["Ali$i"];
        return $stmt->execute($parametros);
    }
 
    public function getByParticipante(int $cod): ?array {
        $stmt = $this->db->prepare('SELECT * FROM alimentacion WHERE cod_participante = :cod LIMIT 1');
        $stmt->execute([':cod' => $cod]);
        return $stmt->fetch() ?: null;
    }
 
    public function getAll(): array {
        return $this->db->query('SELECT * FROM alimentacion')->fetchAll();
    }
 
    public static function calcularPuntuacion(array $fila): array {
        $puntuacion = 0;
        for ($i = 1; $i <= 14; $i++) $puntuacion += (int)($fila["Ali{$i}"] ?? 0);
        if ($puntuacion >= 10) $nivel = 'Elevada';
        elseif ($puntuacion >= 7){  $nivel = 'Moderada';}
        else {$nivel = 'Baja';}
        return ['puntuacion' => $puntuacion, 'nivel' => $nivel];
    }
}