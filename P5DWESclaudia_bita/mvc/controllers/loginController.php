<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/usuarioModel.php';

class LoginController extends Controller {

    //Imprime el formulario de login 
    public function loginForm() {
        $error = null;
        include __DIR__ . '/../views/sesion/login.php';
    }

    public function login() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = null;

        $model= new UsuarioModel();
        $usuario = $model->getByUsername($username);

        if ($usuario && !password_verify($password, $usuario['password'])) {
            $model->hashearPasswordsPlanas(); //Hashea las contraseñas 
            $usuario = $model->getByUsername($username); //Vuelve a buscar el usuario con la contrasenia ya hasheada
        }

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['id_user'] = $usuario['id_user'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['rol']= $model->getRol($usuario['id_user']);

            if ($_SESSION['rol'] === 'administrador') {
                header('Location: index.php?c=vistas&m=admin'); //Redirige a la pantalla de admin
            } else {
                header('Location: index.php?c=vistas&m=seleccionar'); //Redirige a la seleccion de formularios
            }
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
            include __DIR__ . '/../views/sesion/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?c=login&m=loginForm');
        exit;
    }
}