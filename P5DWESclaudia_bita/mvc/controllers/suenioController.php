<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/suenioModel.php';

class SuenioController extends Controller {

    public function guardar(): void {
        if (!$this->tieneSesion()) {
         header('Location: index.php?c=login&m=loginForm');
         exit;}
        $cod= $this->getCodParticipante();
        $model = new SuenioModel();

        if ($model->existe($cod)) {
            header('Location: index.php?c=vistas&m=seleccionar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $errores = [];
            include __DIR__ . '/../views/cuestionarios/suenio.php';
            return;
        }

        //Reacoger los datos en varibales
        $horaAcostar = $this->validarHora($_POST['hora_acostar']?? '');
        $horaLevantar = $this->validarHora($_POST['hora_levantar'] ?? '');
        $horasDorm = $_POST['horas_dormidas']  ?? null;
        $latencia = $this->validarRadio($_POST['latencia']?? null, 0, 3);
        $calidadSubj = $this->validarRadio($_POST['calidad_subjetiva'] ?? null, 0, 3);
        $medicacion = $this->validarRadio($_POST['medicacion']?? null, 0, 3);
        $somnolencia = $this->validarRadio($_POST['somnolencia']?? null, 0, 3);
        $disfAnimo = $this->validarRadio($_POST['disfuncion_animo']?? null, 0, 3);

        $p5 = [];
        foreach (['p5a','p5b','p5c','p5d','p5e','p5f','p5g','p5h','p5i'] as $p) {
            $p5[$p] = $this->validarRadio($_POST[$p] ?? null, 0, 3);
        }
        $p5j= isset($_POST['p5j']) ? $this->validarRadio($_POST['p5j'], 0, 3) : null;
        $p5jDesc = trim($_POST['p5j_descripcion'] ?? '') ?: null;
        $compCama = $this->compCama($_POST['comp'] ?? '');

        $errores = [];
        if ($horaAcostar === null) $errores[] = 'Formato incorrecto en hora de acostarse.';
        if ($horaLevantar === null) $errores[] = 'Formato incorrecto en hora de levantarse.';
        if ($horasDorm !== null && ($horasDorm < 0 || $horasDorm > 24))
            $errores[] = 'Las horas dormidas deben estar entre 0 y 24.';
        if ($p5jDesc !== null && strlen($p5jDesc) > 255)
            $errores[] = 'La descripción de otras razones no puede superar 255 caracteres.';

        if (!empty($errores)) {
            include __DIR__ . '/../views/cuestionarios/suenio.php';
            return;
        }

        $model->guardar([
            'cod_participante' => $cod,
            'Sue1' => $horaAcostar,'Sue2' => $latencia,
            'Sue3' => $horaLevantar, 'Sue4'  => $horasDorm,
            'Sue5a' => $p5['p5a'],'Sue5b' => $p5['p5b'],
            'Sue5c' => $p5['p5c'],'Sue5d' => $p5['p5d'],
            'Sue5e' => $p5['p5e'],'Sue5f' => $p5['p5f'],
            'Sue5g' => $p5['p5g'],'Sue5h' => $p5['p5h'],
            'Sue5i' => $p5['p5i'],'Sue5j' => $p5j,
            'Sue5j_Desc' => $p5jDesc,
            'Sue6' => $calidadSubj,'Sue7'=> $medicacion,
            'Sue8' => $somnolencia,'Sue9'  => $disfAnimo,
            'Sue10' => $compCama,
        ]);

        header('Location: index.php?c=vistas&m=seleccionar&guardado=suenio');
        exit;
    }

    // Valida que el valor sea una hora con el formato HH:MM
    private function validarHora(string $val): ?string {
        $partes = explode(':', $val);
        if (count($partes) < 2) return null;
        $h = (int)$partes[0];
        $m = (int)$partes[1];
        if ($h < 0 || $h > 23 || $m < 0 || $m > 59) return null;
        return $val;
    }
    // Valida que el valor sea un entero entre min y max
    private function validarRadio(?string $val, int $min, int $max): ?int {
        if ($val === null || $val === '') return null;
        $v = (int)$val;
        return ($v >= $min && $v <= $max) ? $v : null;
    }
    //Traduce el valor por la respuesta en la BD
    private function compCama(string $val): ?int {
        return ['solo'=>0,'otra_habitacion'=>1,'misma_habitacion'=>2,'misma_cama'=>3][$val] ?? null;
    }
}