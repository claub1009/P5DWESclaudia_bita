<?php

require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../models/antropometricoModel.php';
require_once __DIR__ . '/../models/participanteModel.php';

class AntropometricoController extends Controller {

    public function guardar() {
        if (!$this->tieneSesion()) {
            header('Location: index.php?c=login&m=loginForm');
            exit;
        }
        $cod = $this->getCodParticipante();
        $model = new AntropometricoModel();

        if ($model->existe($cod)) {
            header('Location: index.php?c=vistas&m=seleccionar');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $errores         = [];
            $codParticipante = $cod; //Pasa el codigo de participante a la vista para que se rellene el campo hidden (para no cambiar el cod)
            include __DIR__ . '/../views/cuestionarios/antropometrico.php';
            return;
        }

        // Guarda los datos si llega por POST

        $peso= $_POST['peso']    !== '' ? (float)$_POST['peso'] : null;
        $altura = $_POST['altura']  !== '' ? (float)$_POST['altura'] : null;
        $cintura = $_POST['cintura'] !== '' ? (float)$_POST['cintura'] : null;
        $cadera = $_POST['cadera']  !== '' ? (float)$_POST['cadera'] : null;

        $tallaCm = ($altura !== null) ? round($altura * 100, 2) : null;
        $imc = ($peso !== null && $altura !== null && $altura > 0) ? round($peso / ($altura * $altura), 2) : null;

        if ($imc === null) {
            $clasImc = null;
        } elseif ($imc < 18.5) {
            $clasImc = 'Bajo peso';
        } elseif ($imc < 25) {
            $clasImc = 'Normopeso';
        } elseif ($imc < 30) {
            $clasImc = 'Sobrepeso';
        } else {
            $clasImc = 'Obesidad';
        }

        // ICC y ICA
        $icc = ($cintura && $cadera)  ? round($cintura / $cadera, 4)          : null;
        $ica = ($cintura && $tallaCm) ? round(($cintura / $tallaCm) * 100, 2) : null;

        $pliegue   = $_POST['pliegue_tricipital']!== '' ? (float)$_POST['pliegue_tricipital']: null;
        $permBrazo = $_POST['perimetro_brazo_relajado'] !== '' ? (float)$_POST['perimetro_brazo_relajado'] : null;
        $pmb       = $_POST['pmb']!== '' ? (float)$_POST['pmb'] : null;
        $masaMusc  = $_POST['masa_muscular_pct']!== '' ? (float)$_POST['masa_muscular_pct']: null;
        $musc_bd   = $_POST['musc_brazo_der']!== '' ? (float)$_POST['musc_brazo_der']: null;
        $musc_bi   = $_POST['musc_brazo_izq']!== '' ? (float)$_POST['musc_brazo_izq']: null;
        $musc_pd   = $_POST['musc_pierna_der']!== '' ? (float)$_POST['musc_pierna_der']: null;
        $musc_pi   = $_POST['musc_pierna_izq']!== '' ? (float)$_POST['musc_pierna_izq']: null;
        $grasa_bd  = $_POST['grasa_brazo_der']!== '' ? (float)$_POST['grasa_brazo_der']: null;
        $grasa_bi  = $_POST['grasa_brazo_izq']!== '' ? (float)$_POST['grasa_brazo_izq']: null;
        $grasa_pd  = $_POST['grasa_pierna_der'] !== '' ? (float)$_POST['grasa_pierna_der']: null;
        $grasa_pi  = $_POST['grasa_pierna_izq'] !== '' ? (float)$_POST['grasa_pierna_izq'] : null;

        $grasaCor= $_POST['grasa_corporal_pct'] !== '' ? (float)$_POST['grasa_corporal_pct'] : null;
        $hidratacion = $_POST['hidratacion']!== '' ? (float)$_POST['hidratacion'] : null;
        $masaOsea    = $_POST['masa_osea']!== '' ? (float)$_POST['masa_osea']: null;

        // tinyint(4) → max 127
        $grasaVisc = $_POST['grasa_visceral']!== '' ? (int)$_POST['grasa_visceral']: null;
        $edadMet   = $_POST['edad_metabolica']!== '' ? (int)$_POST['edad_metabolica'] : null;
        $frecCard  = $_POST['frecuencia_cardiaca'] !== '' ? (int)$_POST['frecuencia_cardiaca'] : null;

        //Validaciones
        $errores = [];
        // decimal(5,2)
        if ($peso!== null && $peso> 999.99) $errores[] = 'El peso no puede superar 999.99 kg.';
        if ($tallaCm!== null && $tallaCm > 999.99) $errores[] = 'La talla calculada no puede superar 999.99 cm.';
        if ($cintura !== null && $cintura > 999.99) $errores[] = 'La cintura no puede superar 999.99 cm.';
        if ($cadera !== null && $cadera > 999.99) $errores[] = 'La cadera no puede superar 999.99 cm.';
        if ($pliegue !== null && $pliegue > 999.99) $errores[] = 'El pliegue tricipital no puede superar 999.99 mm.';
        if ($permBrazo !== null && $permBrazo > 999.99) $errores[] = 'El perímetro del brazo no puede superar 999.99 cm.';
        if ($pmb!== null && $pmb > 999.99) $errores[] = 'El PMB no puede superar 999.99 cm.';
        if ($masaMusc !== null && $masaMusc > 999.99) $errores[] = 'La masa muscular no puede superar 999.99.';
        if ($musc_bd !== null && $musc_bd > 999.99) $errores[] = 'Músculo brazo derecho no puede superar 999.99.';
        if ($musc_bi !== null && $musc_bi > 999.99) $errores[] = 'Músculo brazo izquierdo no puede superar 999.99.';
        if ($musc_pd !== null && $musc_pd > 999.99) $errores[] = 'Músculo pierna derecha no puede superar 999.99.';
        if ($musc_pi !== null && $musc_pi > 999.99) $errores[] = 'Músculo pierna izquierda no puede superar 999.99.';
        if ($grasa_bd !== null && $grasa_bd > 999.99) $errores[] = 'Grasa brazo derecho no puede superar 999.99.';
        if ($grasa_bi !== null && $grasa_bi > 999.99) $errores[] = 'Grasa brazo izquierdo no puede superar 999.99.';
        if ($grasa_pd !== null && $grasa_pd > 999.99) $errores[] = 'Grasa pierna derecha no puede superar 999.99.';
        if ($grasa_pi !== null && $grasa_pi > 999.99) $errores[] = 'Grasa pierna izquierda no puede superar 999.99.';
        // decimal(4,2)
        if ($imc!== null && $imc> 99.99) $errores[] = 'IMC calculado no puede superar 99.99).';
        if ($icc!== null && $icc > 99.99) $errores[] = 'ICC calculado no puede superar 99.99).';;
        if ($ica !== null && $ica > 99.99) $errores[] = 'ICA calculado no puede superar 99.99).';
        if ($grasaCorp !== null && $grasaCorp > 99.99) $errores[] = 'La grasa corporal no puede superar 99.99%.';
        if ($hidratacion !== null && $hidratacion > 99.99) $errores[] = 'La hidratación no puede superar 99.99%.';
        if ($masaOsea !== null && $masaOsea > 99.99) $errores[] = 'La masa ósea no puede superar 99.99 kg.';
        // tinyint(4)
        if ($grasaVisc !== null && $grasaVisc > 127) $errores[] = 'La grasa visceral no puede superar 127.';
        if ($edadMet !== null && $edadMet   > 127) $errores[] = 'La edad metabólica no puede superar 127.';
        if ($frecCard !== null && $frecCard  > 127) $errores[] = 'La frecuencia cardíaca no puede superar 127';

        if (!empty($errores)) {
            $codParticipante = $cod;
            include __DIR__ . '/../views/cuestionarios/antropometrico.php';
            return;
        }

        //Actualiza los datos del participante que el admin creó solo con cod
        $centro = trim($_POST['centro_educativo']    ?? '');
        $familia = trim($_POST['familia_profesional'] ?? '');
        $edad = $_POST['edad'] !== '' ? (int)$_POST['edad'] : null;
        $sexo = trim($_POST['sexo']?? '');

        (new ParticipanteModel())->updateDatos([
            'cod_participante'=> $cod,
            'centro_educativo'=> $centro,
            'familia_profesional' => $familia,
            'edad'=> $edad,
            'sexo' => $sexo,
        ]);
        //Almacena los datos antropométricos
        $model->guardar([
            'cod_participante' => $cod,
            'Ant1'=> $peso,'Ant2' => $tallaCm,'Ant3' => $imc,'Ant4'=> $clasImc,
            'Ant5'=> $cintura,'Ant6'=> $cadera,'Ant7' => $icc,'Ant8'=> $ica,
            'Ant9'=> $pliegue,'Ant10' => $permBrazo,'Ant11' => $pmb,'Ant12' => $masaMusc,
            'Ant13'=> $grasaCorp, 'Ant14' => $hidratacion,
            'Ant15'=> $grasaVisc, 'Ant16' => $masaOsea,
            'Ant17'=> $edadMet,
            'Ant18_BD' => $musc_bd,'Ant18_BI' => $musc_bi, 'Ant18_PD' => $musc_pd, 'Ant18_PI' => $musc_pi,
            'Ant19_BD'=> $grasa_bd, 'Ant19_BI' => $grasa_bi,'Ant19_PD' => $grasa_pd,'Ant19_PI' => $grasa_pi,
            'Ant20'=> $frecCard,
            'Ant21'=> trim($_POST['observaciones'] ?? '') ?: null,
        ]);

        header('Location: index.php?c=vistas&m=seleccionar&guardado=antropometrico');
        exit;
    }

}