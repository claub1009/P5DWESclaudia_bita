<?php
require __DIR__ . '/Controller.php';
require __DIR__ . '/../models/participanteModel.php';
require __DIR__ . '/../models/actividadModel.php';
require __DIR__ . '/../models/dietamedModel.php';
require __DIR__ . '/../models/antropometricoModel.php';
require __DIR__ . '/../models/suenioModel.php';
require __DIR__ . '/../models/usuarioModel.php';

class VistasController extends Controller {


    public function publico(): void {
        $totalParticipantes= (new ParticipanteModel())->count();
        $imcDistribucion= (new AntropometricoModel())->imcDistribucion();
        $actividadNiveles = $this->actividadNiveles();
        $suenioCalidad = $this->suenioCalidad();
        $alimentacionAdherencia = $this->alimentacionAdherencia();
        $esAdmin= false;
        include __DIR__ . '/../views/publico/index.php';
    }

    public function index(): void {
        $this->requireRole('administrador');
        $totalParticipantes= (new ParticipanteModel())->count();
        $imcDistribucion = (new AntropometricoModel())->imcDistribucion();
        $actividadNiveles = $this->actividadNiveles();
        $suenioCalidad = $this->suenioCalidad();
        $alimentacionAdherencia = $this->alimentacionAdherencia();
        $participantes= (new ParticipanteModel())->getParticipantes();
        $esAdmin = true;
        include __DIR__ . '/../views/publico/index.php';
    }

    public function resultados(): void {
        $this->requireRole('administrador');

        $cod = isset($_GET['cod']) ? (int)$_GET['cod'] : null;
        if ($cod <= 0) {$cod = null;}
        $tipo = $_GET['tipo'] ?? null;

        if (!$cod) {
            header('Location: index.php?c=vistas&m=index');
            exit;
        }

        $participante = (new ParticipanteModel())->getByCod($cod);
        if (!$participante) {
            header('Location: index.php?c=vistas&m=index');
            exit;
        }

        $estado= (new ParticipanteModel())->getEstadoCuestionarios($cod);
        $datos= null;
        $tiposValidos = ['actividad', 'alimentacion', 'antropometrico', 'sueno'];

        if ($tipo && in_array($tipo, $tiposValidos)) {
            $datos = $this->cargarCuestionario($cod, $tipo);
        }

        include __DIR__ . '/../views/admin/participante.php';
    }

    public function admin(): void {
    $this->requireRole('administrador');
    $participantes = (new ParticipanteModel())->getAll();

    $modelUsuario = new UsuarioModel();
    $usuarios     = $modelUsuario->getAll();
    foreach ($usuarios as &$u) {
        $u['rol'] = $modelUsuario->getRol($u['id_user']);
    }
    unset($u); //Para que no se guarde en el siguiente foreach

    // Datos API si se ha enviado el formulario
    $apiResultado = null;
    if (isset($_GET['api'])) {
     

        $cod = isset($_GET['cod']) ? (int)$_GET['cod'] : null;
        if ($cod <= 0) {$cod = null;}
        $tipo = $_GET['tipo'] ?? null;
        $tipos = ['actividad', 'dietamed', 'antropometrico', 'suenio'];

        if ($cod && $tipo && in_array($tipo, $tipos)) {
            // Un formulario de un participante
            $apiResultado = $this->cargarCuestionario($cod, $tipo);
        } elseif ($cod) {
            // Todos los formularios de un participante
            $apiResultado = [];
            foreach ($tipos as $t) {
                $apiResultado[$t] = $this->cargarCuestionario($cod, $t);
            }
        } else {
            // Todos los datos
            $apiResultado = [];
            foreach ($tipos as $t) {
                $model = $this->getModeloPorTipo($t);
                $filas = $model->getAll();
                $apiResultado[$t] = [];
                foreach ($filas as $f) {
                    $apiResultado[$t][] = $this->cargarCuestionario($f['cod_participante'], $t);
                }
            }
        }
    }


    include __DIR__ . '/../views/admin/admin.php';
}

    public function seleccionar(): void {
        if (!$this->tieneSesion()) {
            header('Location: index.php?c=login&m=loginForm');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cod = isset($_POST['cod_participante']) ? (int)$_POST['cod_participante'] : null;
            if ($cod <= 0) {$cod = null;}
            if (!$cod || !(new ParticipanteModel())->getByCod($cod)) {
                $error  = 'Código no encontrado.';
                $estado = [];
                include __DIR__ . '/../views/cuestionarios/seleccionar.php';
                return;
            }
            $_SESSION['cod_participante'] = $cod;
        }

        if (empty($_SESSION['cod_participante'])) {
            $error  = null;
            $estado = [];
            include __DIR__ . '/../views/cuestionarios/seleccionar.php';
            return;
        }

        $cod= (int)$_SESSION['cod_participante'];
        $error = null;
        $estado = (new ParticipanteModel())->getEstadoCuestionarios($cod);
        include __DIR__ . '/../views/cuestionarios/seleccionar.php';
    }

    //Carga un cuestionario concreto
    private function cargarCuestionario(int $cod, string $tipo): ?array {
    switch ($tipo) {
        case 'actividad':
            $cuestionario = (new ActividadModel())->getByParticipante($cod);
            return $cuestionario ? array_merge($cuestionario, ActividadModel::calcularMET($cuestionario)) : null;
        case 'dietamed':
            $cuestionario = (new DietamedModel())->getByParticipante($cod);
            return $cuestionario ? array_merge($cuestionario, DietamedModel::calcularPuntuacion($cuestionario)) : null;
        case 'antropometrico':
            return (new AntropometricoModel())->getByParticipante($cod);
        case 'suenio':
            $cuestionario = (new SuenioModel())->getByParticipante($cod);
            return $cuestionario ? array_merge($cuestionario, SuenioModel::calcularPSQI($cuestionario)) : null;
        default:
            return null;
    }
}

    // Mide los niveles, calidades y adherencia 

    private function actividadNiveles(): array {
        $cont = ['Alto' => 0, 'Moderado' => 0, 'Bajo o inactivo' => 0];
        foreach ((new ActividadModel())->getAll() as $fila) {
            $nivel = ActividadModel::calcularMET($fila)['nivel'];
            if (isset($cont[$nivel])) $cont[$nivel]++;
        }
        $resultado = [];
        foreach ($cont as $nivel => $total) $resultado[] = ['nivel' => $nivel, 'total' => $total];
        return $resultado;
    }

    private function suenioCalidad(): array {
        $cont = ['Buena' => 0, 'Mala (moderada)' => 0, 'Mala (severa)' => 0];
        foreach ((new SuenioModel())->getAll() as $fila) {
            $calidad = SuenioModel::calcularPSQI($fila)['calidad'];
            if (isset($cont[$calidad])) $cont[$calidad]++;
        }
        $resultado = [];
        foreach ($cont as $calidad => $total) $resultado[] = ['calidad' => $calidad, 'total' => $total];
        return $resultado;
    }

    private function alimentacionAdherencia(): array {
        $cont = ['Baja' => 0, 'Moderada' => 0, 'Elevada' => 0];
        foreach ((new DietamedModel())->getAll() as $fila) {
            $nivel = DietamedModel::calcularPuntuacion($fila)['nivel'];
            if (isset($cont[$nivel])) $cont[$nivel]++;
        }
        $resultado = [];
        foreach ($cont as $nivel => $total) $resultado[] = ['nivel' => $nivel, 'total' => $total];
        return $resultado;
    }

    private function getModeloPorTipo(string $tipo): object {
    switch ($tipo) {
        case 'actividad':return new ActividadModel();
        case 'dietamed':return new DietamedModel();
        case 'antropometrico': return new AntropometricoModel();
        case 'suenio':return new SuenioModel();
        default:return new ActividadModel();
    }
}
}
