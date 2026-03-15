<?php
class Controller { //Todos los controladores heredan de esta clase

    //Comprobar si el usuario esta logueado
    protected function tieneSesion(): bool {
        return !empty($_SESSION['id_user']);
    }
    //Comprobar que tiene el rol adecuado, si no redirige a error 403
    protected function requireRole(string $rol): void {
        if (!$this->tieneSesion()) {
            header('Location: index.php?c=login&m=loginForm');
            exit;
        }
        if (($_SESSION['rol'] ?? '') !== $rol) {
            http_response_code(403);
            echo '<h1>Acceso denegado</h1><p><a href="index.php">Inicio</a></p>';
            exit;
        }
    }
    //Recupera el codigo de participante de la sesión
    protected function getCodParticipante(): int {
        if (empty($_SESSION['cod_participante'])) {
            header('Location: index.php?c=vistas&m=seleccionar');
            exit;
        }
        return (int) $_SESSION['cod_participante'];
    }
}