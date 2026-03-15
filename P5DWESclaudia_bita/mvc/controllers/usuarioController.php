<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/usuarioModel.php';
require_once __DIR__ . '/../models/participanteModel.php';

class UsuarioController extends Controller {

    public function form(): void { //Editar o crear usuario
        $this->requireRole('administrador');

        $id = (isset($_GET['id']) && (int)$_GET['id'] > 0) ? (int)$_GET['id'] : null;
        $model= new UsuarioModel();
        $usuario = $id ? $model->getById($id) : null;
        $roles= $model->getRolesList();
        $rolUsuario = $id ? $model->getRol($id) : '';

        if ($id && !$usuario) { // Si el usuario no existe en la base de datos
            header('Location: index.php?c=usuario&m=index');
            exit;
        }

        $errores= [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $rolSeleccionado = isset($_POST['rol']) ? (int)$_POST['rol'] : null;

    if (empty($username) || strlen($username) > 20)
        $errores[] = 'El nombre de usuario debe tener entre 1 y 20 caracteres';

    $yaexiste = $model->getByUsername($username);
    if ($yaexiste && (int)$yaexiste['id_user'] !== $id)
        $errores[] = 'El nombre de usuario ya existe.';

    if (empty($errores)) {
        if ($id === null) { //Se crea nuevo usuario si no hay un id pasado por get
            $id = $model->create($username, password_hash($password, PASSWORD_BCRYPT));
        } else {
            $model->updateUsername($id, $username);
            if ($password !== '') $model->updatePassword($id, password_hash($password, PASSWORD_BCRYPT));
        }
        if ($rolSeleccionado) $model->setRol($id, $rolSeleccionado);
        header('Location: index.php?c=vistas&m=admin&msj=guardado'); //Se asigna rol a un usuario ya creado
        exit;
            }
        }

        include __DIR__ . '/../views/admin/usuario.php';
    }

    public function eliminar(): void {
        $this->requireRole('administrador');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id || $id === (int)$_SESSION['id_user']) { //No permitir que un usuario se elimine a si mismo
            header('Location: index.php?c=vistas&m=admin');
            exit;
        }
        (new UsuarioModel())->delete($id);
        header('Location: index.php?c=vistas&m=admin&msj=eliminado');
        exit;
    }

     public function crearParticipante() {
        $this->requireRole('administrador');
 
        $errores = [];
 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cod = isset($_POST['cod_participante']) ? (int)$_POST['cod_participante'] : null;
            if ($cod <= 0) $cod = null;
 
            if (!$cod) {
                $errores[] = 'Introduce un código válido (>0).';
            } else {
                $model = new ParticipanteModel();
                if ($model->getByCod($cod)) {
                    $errores[] = 'Ya existe un participante con ese código.';
                } else {
                    $model->createCodigo($cod);
                    header('Location: index.php?c=vistas&m=admin&msj=participante_creado');
                    exit;
                }
            }
        }
 
        include __DIR__ . '/../views/admin/crearParticipante.php';
    }
}