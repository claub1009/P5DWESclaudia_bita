<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/dietamedModel.php';

class DietamedController extends Controller {

    public function guardar(): void {
        if (!$this->tieneSesion()) {
            header('Location: index.php?c=login&m=loginForm');
        exit;
        }
        $cod = $this->getCodParticipante();
        $model = new DietamedModel();
        if ($model->existe($cod)) {
            header('Location: index.php?c=vistas&m=seleccionar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $errores = [];
            include __DIR__ . '/../views/cuestionarios/dietamed.php';
            return;
        }

        $datos = ['cod_participante' => $cod];
        $errores = [];

        for ($i = 1; $i <= 14; $i++) {
            $val = $_POST["p$i"] ?? null;
            if ($val !== '0' && $val !== '1') {
                $errores[] = "Pregunta $i: valor no válido.";
                $datos["Ali$i"] = 0;
            } else {
                $datos["Ali$i"] = (int)$val;
            }
        }

        if (!empty($errores)) {
            include __DIR__ . '/../views/cuestionarios/dietamed.php';
            return;
        }

        $model->guardar($datos);
        header('Location: index.php?c=vistas&m=seleccionar&guardado=dietamed');
        exit;
    }
}