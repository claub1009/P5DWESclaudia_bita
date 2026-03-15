<?php
require_once __DIR__ . '/conexion.php';
class AntropometricoModel {

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

 public function existe(int $cod): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM antropometrico WHERE cod_participante = :cod');
        $stmt->execute([':cod' => $cod]);
        return (bool) $stmt->fetchColumn();
    }
 
    public function guardar(array $datos): bool {
        $stmt = $this->db->prepare('INSERT INTO antropometrico (cod_participante,Ant1, Ant2, Ant3, Ant4, Ant5, Ant6, Ant7, Ant8,
               Ant9, Ant10, Ant11, Ant12, Ant13, Ant14, Ant15, Ant16, Ant17,Ant18_BD, Ant18_BI, Ant18_PD, Ant18_PI,
               Ant19_BD, Ant19_BI, Ant19_PD, Ant19_PI,Ant20, Ant21) VALUES (:cod,:ant1, :ant2, :ant3, :ant4, :ant5, :ant6, :ant7, :ant8,
               :ant9, :ant10, :ant11, :ant12, :ant13, :ant14, :ant15, :ant16, :ant17,
               :ant18bd, :ant18bi, :ant18pd, :ant18pi,:ant19bd, :ant19bi, :ant19pd, :ant19pi, :ant20, :ant21
             )'
        );
        return $stmt->execute([
            ':cod'    => $datos['cod_participante'],
            ':ant1'   => $datos['Ant1'],':ant2' => $datos['Ant2'],
            ':ant3'   => $datos['Ant3'],':ant4' => $datos['Ant4'],
            ':ant5'   => $datos['Ant5'],':ant6' => $datos['Ant6'],
            ':ant7'   => $datos['Ant7'], ':ant8' => $datos['Ant8'],
            ':ant9'   => $datos['Ant9']?? null, ':ant10'=> $datos['Ant10']  ?? null,
            ':ant11'  => $datos['Ant11']?? null, ':ant12' => $datos['Ant12']  ?? null,
            ':ant13'  => $datos['Ant13'] ?? null, ':ant14' => $datos['Ant14']  ?? null,
            ':ant15'  => $datos['Ant15']?? null, ':ant16' => $datos['Ant16']  ?? null,
            ':ant17'  => $datos['Ant17']?? null,
            ':ant18bd'=> $datos['Ant18_BD'] ?? null, ':ant18bi'=> $datos['Ant18_BI'] ?? null,
            ':ant18pd'=> $datos['Ant18_PD'] ?? null, ':ant18pi'=> $datos['Ant18_PI'] ?? null,
            ':ant19bd'=> $datos['Ant19_BD'] ?? null, ':ant19bi'=> $datos['Ant19_BI'] ?? null,
            ':ant19pd'=> $datos['Ant19_PD'] ?? null, ':ant19pi'=> $datos['Ant19_PI'] ?? null,
            ':ant20'  => $datos['Ant20']?? null, ':ant21'  => $datos['Ant21']  ?? null]);
    }
 
    public function getByParticipante(int $cod): ?array {
        $stmt = $this->db->prepare('SELECT * FROM antropometrico WHERE cod_participante = :cod LIMIT 1');
        $stmt->execute([':cod' => $cod]);
        return $stmt->fetch() ?: null;
    }
 
    public function getAll(): array {
        return $this->db->query('SELECT * FROM antropometrico')->fetchAll();
    }
 
    public function imcDistribucion(): array {
        return $this->db->query('SELECT Ant4 AS clasificacion, COUNT(*) AS total
               FROM antropometrico WHERE Ant4 IS NOT NULL GROUP BY Ant4'
        )->fetchAll();
    }
}