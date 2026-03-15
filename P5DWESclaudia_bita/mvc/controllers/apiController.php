<?php

require_once __DIR__ . '/../models/actividadModel.php';
require_once __DIR__ . '/../models/dietamedModel.php';
require_once __DIR__ . '/../models/antropometricoModel.php';
require_once __DIR__ . '/../models/suenioModel.php';

class ApiController {

    // index.php/api/responses
    public function responses(): void {
        $this->requireAdmin();

        $tipo  = $_GET['tipo'] ?? null;
        $tipos = ['actividad', 'dietamed', 'antropometrico', 'suenio'];

        if ($tipo && !in_array($tipo, $tipos)) {
            header("Content-Type: application/json");
            echo json_encode(['error' => 'Tipo no válido.']);
            return;
        }

        $resultado = [];
        foreach ($tipo ? [$tipo] : $tipos as $t) {
            $modelo = $this->getModelo($t);
            $filas = $modelo->getAll();
            $resultado[$t] = [];
            foreach ($filas as $f) {
                $resultado[$t][] = $this->totales($f, $t);
            }
        }

        header("Content-Type: application/json");
        echo json_encode($resultado);
    }

    // GET index.php/api/responses/cod
    public function responsesByCod(int $cod): void {
        $this->requireAdmin();

        $resultado = ['cod_participante' => $cod];
        foreach (['actividad', 'dietamed', 'antropometrico', 'suenio'] as $t) {
            $fila= $this->getModelo($t)->getByCod($cod);
            $resultado[$t]= $fila ? $this->totales($fila, $t) : null;
        }

        header("Content-Type: application/json");
        echo json_encode($resultado);
    }

    // GET index.php/api/responses/cod/tipo
    public function responsesByCodTipo(int $cod, string $tipo): void {
        $this->requireAdmin();

        $tipos = ['actividad', 'dietamed', 'antropometrico', 'suenio'];
        if (!in_array($tipo, $tipos)) {
            header("Content-Type: application/json");
            echo json_encode(['error' => 'Tipo no válido.']);
            return;
        }

        $fila = $this->getModelo($tipo)->getByCod($cod);

        header("Content-Type: application/json");
        echo json_encode($fila ? $this->totales($fila, $tipo) : ['error' => 'Sin datos.']);
    }

    //Dependiendo del tipo, se carga el modelo correspondiente
   private function getModelo(string $tipo): object {
    switch ($tipo) {
        case 'actividad':return new ActividadModel();
        case 'dietamed':return new DietamedModel();
        case 'antropometrico': return new AntropometricoModel();
        case 'suenio':return new SuenioModel();
        default:return new ActividadModel();
    }
}
    //Añadir valores totales calculados
   private function totales(array $fila, string $tipo): array {
    switch ($tipo) {
        case 'actividad':
            return array_merge($fila, ['calculado' => ActividadModel::calcularMET($fila)]);
        case 'dietamed':
            return array_merge($fila, ['calculado' => DietamedModel::calcularPuntuacion($fila)]);
        case 'suenio':
            return array_merge($fila, ['calculado' => SuenioModel::calcularPSQI($fila)]);
        default:
            return $fila;
    }
}

    private function requireAdmin(): void {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'administrador') {
            header("Content-Type: application/json");
            echo json_encode(['error' => 'Acceso denegado.']);
            exit;
        }
    }
}