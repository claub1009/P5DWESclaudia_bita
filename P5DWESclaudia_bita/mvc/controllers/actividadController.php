<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/actividadModel.php';

class ActividadController extends Controller {

    // Muestra el formulario o guarda los datos si hay post
    public function guardar(): void {
        if (!$this->tieneSesion()) {
            header('Location: index.php?c=login&m=loginForm'); 
        exit;
        }
        $cod = $this->getCodParticipante();
        $model = new ActividadModel();

        if ($model->existe($cod)) {
            header('Location: index.php?c=vistas&m=seleccionar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') { //Muestra el formulario si llega por GET
            $errores = [];
            include __DIR__ . '/../views/cuestionarios/actividad.php';
            return;
        }
        // Guarda los datos si llega por POST
        $sinVigorosa = isset($_POST['sin_actividad_vigorosa']);
        $sinModerada = isset($_POST['sin_actividad_moderada']);
        $sinCaminata = isset($_POST['sin_caminata']);

        $acf1 = $sinVigorosa ? 0 : $this->validarDias($_POST['dias_vigorosa']?? null);
        $acf2 = $sinVigorosa ? null : $this->validarMin($_POST['minutos_vigorosa'] ?? null, isset($_POST['ns_vigorosa']));
        $acf3 = $sinModerada ? 0 : $this->validarDias($_POST['dias_moderada']?? null);
        $acf4 = $sinModerada ? null : $this->validarMin($_POST['minutos_moderada'] ?? null, isset($_POST['ns_moderada']));
        $acf5 = $sinCaminata ? 0 : $this->validarDias($_POST['dias_caminata']?? null);
        $acf6 = $sinCaminata ? null : $this->validarMin($_POST['minutos_caminata'] ?? null, isset($_POST['ns_caminata']));
        $acf7 = $this->validarMin($_POST['minutos_sentado'] ?? null, isset($_POST['ns_sentado']));

        // Validaciones
        $errores = [];
        if (!$sinVigorosa && $acf1 === null) $errores[] = 'Días de actividad vigorosa valor no válido.';
        if (!$sinModerada && $acf3 === null) $errores[] = 'Días de actividad moderada valor no válido.';
        if (!$sinCaminata && $acf5 === null) $errores[] = 'Días de caminata valor no válido.';
        if (!$sinVigorosa && $acf2 === null) $errores[] = 'Minutos de actividad vigorosa debe estar entre 1 y 1440.';
        if (!$sinModerada && $acf4 === null) $errores[] = 'Minutos de actividad moderada debe estar entre 1 y 1440.';
        if (!$sinCaminata && $acf6 === null) $errores[] = 'Minutos de caminata debe estar entre 10 y 1440.';
        if ($acf7 === null) $errores[] = 'Minutos sentado debe estar entre 1 y 1440.';

        //Si hay errores, muestra el formulario con estos
        if (!empty($errores)) {
            include __DIR__ . '/../views/cuestionarios/actividad.php';
            return;
        }
        //Guarda los datos si están validados
        $model->guardar([
            'cod_participante' => $cod,
            'AcF1' => $acf1, 'AcF2' => $acf2, 'AcF3' => $acf3, 'AcF4' => $acf4,
            'AcF5' => $acf5, 'AcF6' => $acf6, 'AcF7' => $acf7,
        ]);

        //Redirige a la pantalla de seleccionar mmostrando que este formulario ya se ha guardado
        header('Location: index.php?c=vistas&m=seleccionar&guardado=actividad');
        exit;
    }

private function validarDias($val) {
    if ($val === null || $val === '') return null;
    $v = (int)$val;
    return ($v >= 0 && $v <= 7) ? $v : null;
}

private function validarMin($val, $noSabe) {
    if ($noSabe) return -1;
    if ($val === null || $val === '') return null;
    $v = (int)$val;
    return ($v >= 1 && $v <= 1440) ? $v : null;
}
}