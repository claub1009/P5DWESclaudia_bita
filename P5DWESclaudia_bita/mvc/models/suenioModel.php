<?php
require_once __DIR__ . '/conexion.php';
class SuenioModel {

    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function existe(int $cod): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM sueno WHERE cod_participante = :cod');
        $stmt->execute([':cod' => $cod]);
        return (bool) $stmt->fetchColumn();
    }
 
    public function guardar(array $data): bool {
        $stmt = $this->db->prepare('INSERT INTO sueno (cod_participante, Sue1, Sue2, Sue3, Sue4,
               Sue5a, Sue5b, Sue5c, Sue5d, Sue5e, Sue5f, Sue5g, Sue5h, Sue5i, Sue5j, Sue5j_Desc,
               Sue6, Sue7, Sue8, Sue9, Sue10) VALUES (:cod, :sue1, :sue2, :sue3, :sue4,
               :sue5a, :sue5b, :sue5c, :sue5d, :sue5e, :sue5f, :sue5g, :sue5h, :sue5i, :sue5j, :sue5j_desc,
               :sue6, :sue7, :sue8, :sue9, :sue10)');
        return $stmt->execute([
            ':cod'=> $data['cod_participante'],
            ':sue1'=> $data['Sue1'], ':sue2'=> $data['Sue2'],
            ':sue3'=> $data['Sue3'],':sue4' => $data['Sue4'],
            ':sue5a'=> $data['Sue5a'],':sue5b' => $data['Sue5b'],
            ':sue5c'=> $data['Sue5c'], ':sue5d' => $data['Sue5d'],
            ':sue5e'=> $data['Sue5e'], ':sue5f' => $data['Sue5f'],
            ':sue5g'=> $data['Sue5g'], ':sue5h' => $data['Sue5h'],
            ':sue5i'=> $data['Sue5i'],
            ':sue5j'=> $data['Sue5j'] ?? null,
            ':sue5j_desc' => $data['Sue5j_Desc'] ?? null,
            ':sue6'=> $data['Sue6'], ':sue7'  => $data['Sue7'],
            ':sue8'=> $data['Sue8'],':sue9'  => $data['Sue9'],
            ':sue10'=> $data['Sue10']]);
    }
 
    public function getByParticipante(int $cod): ?array {
        $stmt = $this->db->prepare('SELECT * FROM sueno WHERE cod_participante = :cod LIMIT 1');
        $stmt->execute([':cod' => $cod]);
        return $stmt->fetch() ?: null;
    }
 
    public function getAll(): array {
        return $this->db->query('SELECT * FROM sueno')->fetchAll();
    }
 
    public static function calcularPSQI(array $fila): array {
        $i1 = (int)$fila['Sue6'];
 
        $sumaLat = (int)$fila['Sue2'] + (int)$fila['Sue5a'];
        $i2 = self::pRango($sumaLat, [0=>0, 2=>1, 4=>2, 6=>3]);
 
        $horas = (float)$fila['Sue4'];
        $i3 = $horas > 7 ? 0 : ($horas >= 6 ? 1 : ($horas >= 5 ? 2 : 3));
 
        $i4 = 0; 
        $eficiencia = null; 
        $horasEnCama = null;
        if (!empty($fila['Sue1']) && !empty($fila['Sue3'])) {
            $diferencia = self::aMinutos($fila['Sue3']) - self::aMinutos($fila['Sue1']);
            if ($diferencia <= 0) $diferencia += 1440; // cruce de medianoche
            $horasEnCama = $diferencia / 60;
            if ($horasEnCama > 0) {
                $eficiencia = ((float)$fila['Sue4'] / $horasEnCama) * 100;
                $i4 = $eficiencia > 85 ? 0 : ($eficiencia >= 75? 1: ($eficiencia >= 65 ? 2 : 3)); //Puntuacion segun eficiencia
            }
        }
 
        $sumaPert = 0;
        foreach (['Sue5b','Sue5c','Sue5d','Sue5e','Sue5f','Sue5g','Sue5h','Sue5i','Sue5j'] as $k) {
            $sumaPert += (int)($fila[$k] ?? 0);
        }
        $i5 = self::pRango($sumaPert, [0=>0, 9=>1, 18=>2, 27=>3]);
 
        $i6    = (int)$fila['Sue7'];
        $i7    = self::pRango((int)$fila['Sue8'] + (int)$fila['Sue9'], [0=>0, 2=>1, 4=>2, 6=>3]);
        $total = $i1 + $i2 + $i3 + $i4 + $i5 + $i6 + $i7;
 
        return ['i1' => $i1, 'i2' => $i2, 'i3' => $i3, 'i4' => $i4, 'i5' => $i5, 'i6' => $i6, 'i7' => $i7,
            'total'=> $total,
            'eficiencia'=> $eficiencia  !== null ? round($eficiencia, 2)  : null,
            'horas_en_cama' => $horasEnCama !== null ? round($horasEnCama, 2) : null,
            'calidad'=> $total <= 5 ? 'Buena' : ($total <= 10 ? 'Mala (moderada)' : 'Mala (severa)'),
        ];
    }
 
    // Devuelve la puntuacion segun el rango maximo que supere
    private static function pRango(int $value, array $rangos): int {
        $maxrango = 0;
        foreach ($rangos as $max => $p) {
            $maxrango = $p;
            if ($value <= $max) return $p;
        }
        return $maxrango;
    }
 
    // Convierte campo time de MySQL a minutos
    private static function aMinutos(string $hhmm): int {
        $partes = explode(':', $hhmm);
        return ((int)$partes[0]) * 60 + ((int)($partes[1] ?? 0));
    }
}