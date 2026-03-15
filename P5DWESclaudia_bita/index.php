<?php

session_start();

$controladores = [
    'login'=> 'loginController',
    'actividad' => 'actividadController',
    'dietamed'=> 'dietamedController',
    'antropometrico' => 'antropometricoController',
    'suenio'=> 'suenioController',
    'api'=> 'apiController',
    'usuario'=> 'usuarioController',
    'vistas'=> 'vistasController'];

//Api
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri= trim($uri, '/');
$partes = explode('/', $uri);

if (($partes[1] ?? '') === 'api' && ($partes[2] ?? '') === 'responses') {
    require_once __DIR__ . '/mvc/controllers/apiController.php';
    $api= new ApiController();
    $cod = isset($partes[3]) ? (int)$partes[3] : null;
    if ($cod <= 0) $cod = null;
    $tipo= $partes[4] ?? null;

    if ($cod && $tipo) {
        $api->getByCuestionario((int)$cod, $tipo);}
    elseif ($cod) {
        $api->getAllByUser((int)$cod);}
    else {
        $api->getAll();}

} else {

    //Si no hay URI
    $c = $_GET['c'] ?? 'vistas';
    $m = $_GET['m'] ?? 'publico';

    if (!isset($controladores[$c])) {
        http_response_code(404);
        echo '<h1>No encontrado</h1><p><a href="index.php">Inicio</a></p>';
    } else {
        $clase= $controladores[$c];
        $archivo = __DIR__ . '/mvc/controllers/'. $clase .'.php';
        require_once $archivo;
        $controlador = new (ucfirst($clase))();

        if (!method_exists($controlador, $m)) {
            http_response_code(404);
            echo '<h1>No encontrado</h1><p><a href="index.php">Inicio</a></p>';
        } else {
            $controlador->$m();
        }
    }
}