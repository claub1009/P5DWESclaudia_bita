<?php
require_once __DIR__ . '/conexion.php';
class ActividadModel {

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function existe(int $cod): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM actividad WHERE cod_participante = :cod');
        $stmt->execute([':cod' => $cod]);
        return (bool) $stmt->fetchColumn();
    }
 
    public function guardar(array $datos): bool {
        $stmt = $this->db->prepare('INSERT INTO actividad (cod_participante, AcF1, AcF2, AcF3, AcF4, AcF5, AcF6, AcF7)
             VALUES (:cod, :acf1, :acf2, :acf3, :acf4, :acf5, :acf6, :acf7)');
        return $stmt->execute([
            ':cod' => $datos['cod_participante'],
            ':acf1'=> $datos['AcF1'], ':acf2' => $datos['AcF2'],
            ':acf3'=> $datos['AcF3'], ':acf4' => $datos['AcF4'],
            ':acf5'=> $datos['AcF5'], ':acf6' => $datos['AcF6'],
            ':acf7'=> $datos['AcF7']]);
    }
 
    public function getByParticipante(int $cod): ?array {
        $stmt = $this->db->prepare('SELECT * FROM actividad WHERE cod_participante = :cod LIMIT 1');
        $stmt->execute([':cod' => $cod]);
        return $stmt->fetch() ?: null;
    }
 
    public function getAll(): array {
        return $this->db->query('SELECT * FROM actividad')->fetchAll();
    }
 
    public static function calcularMET(array $fila): array {
        $dias_vig = (int)($fila['AcF1'] ?? 0);
        $min_vig =($fila['AcF2'] === null || $fila['AcF2'] == -1)? 0:(int)$fila['AcF2'];
        $dias_mod= (int)($fila['AcF3'] ?? 0);
        $min_mod = ($fila['AcF4'] === null || $fila['AcF4'] == -1)? 0:(int)$fila['AcF4'];
        $dias_cam =(int)($fila['AcF5'] ?? 0);
        $min_cam = ($fila['AcF6'] === null || $fila['AcF6'] == -1)? 0:(int)$fila['AcF6'];
 
        $met_cam= 3.3 * $min_cam * $dias_cam;
        $met_mod=4.0 * $min_mod * $dias_mod;
        $met_vig= 8.0 * $min_vig * $dias_vig;
        $met_tot= $met_cam + $met_mod + $met_vig;
 
        $nivel = 'Bajo o inactivo';
        if (($dias_vig >= 3 && $met_vig >= 1500)
            || (($dias_vig + $dias_mod + $dias_cam) >= 7 && $met_tot >= 3000)) {
            $nivel = 'Alto';
        } elseif (($dias_vig >= 3 && $min_vig >= 20)
            || (($dias_mod + $dias_cam) >= 5 && ($min_mod >= 30 || $min_cam >= 30))
            || (($dias_vig + $dias_mod + $dias_cam) >= 5 && $met_tot >= 600)) {
            $nivel = 'Moderado';
        }
 
        return [
            'met_caminata' => round($met_cam, 2),
            'met_moderada' => round($met_mod, 2),
            'met_vigorosa' => round($met_vig, 2),
            'met_total'=> round($met_tot, 2),
            'nivel'=> $nivel,
        ];
    }
}