<?php
session_start(); // Inicia la sesión al comienzo del archivo

// Importar las clases necesarias
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Usuario.php';
require_once __DIR__ . '/../model/entities/Persona.php';
require_once __DIR__ . '/../model/entities/Direccion.php';

// Crear la conexión utilizando PDO
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Establecer el modo de error a excepción
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}

// Crear una instancia del controlador
$controller = new ControllerClientePerfil($conn);

$action = $_GET['action'];

if ($action == 'actualizarPerfil') {
    echo $controller->actualizarPerfil($_POST);
} elseif ($action == 'cambiarContrasena') {
    echo $controller->cambiarContrasena($_POST);
} elseif ($action == 'actualizarDireccion') {
    echo $controller->actualizarDireccion($_POST);
}

class ControllerClientePerfil {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function actualizarPerfil($datos) {
        $idPersona = $_SESSION['idPersona'];
        $usuarioActual = Usuario::getUsuarioById($this->conn, $idPersona);

        if (!$usuarioActual) {
            return json_encode(array('status' => 'error', 'message' => 'Usuario no encontrado.'));
        }

        $usuario = new Usuario();
        $usuario->idPersona = $idPersona;
        $usuario->correo = $_POST['correo'];
        $usuario->usuario = $_POST['usuario'];
        $usuario->fechaModificacion = date('Y-m-d H:i:s');

        // Verificar si el correo ha cambiado y si ya está registrado
        if ($usuarioActual['correo'] != $usuario->correo) {
            $correoRegistrado = Usuario::isCorreoRegistrado($this->conn, $usuario->correo);
            if ($correoRegistrado) {
                return json_encode(array('status' => 'error', 'message' => 'El correo electrónico ya está registrado.'));
            }
        }

        // Verificar si el usuario ha cambiado y si ya está registrado
        if ($usuarioActual['usuario'] != $usuario->usuario) {
            $usuarioRegistrado = Usuario::isUsuarioRegistrado($this->conn, $usuario->usuario);
            if ($usuarioRegistrado) {
                return json_encode(array('status' => 'error', 'message' => 'El usuario ya está registrado.'));
            }
        }

        // Verificar si el celular ha cambiado y si ya está registrado
        $personaActual = Persona::getById($this->conn, $idPersona);
        if ($personaActual['celular'] != $_POST['celular']) {
            $celularRegistrado = Persona::isCelularRegistrado($this->conn, $_POST['celular']);
            if ($celularRegistrado) {
                return json_encode(array('status' => 'error', 'message' => 'El número de celular ya está registrado.'));
            }
        }

        // Actualizar datos si han cambiado
        if ($usuarioActual['correo'] != $usuario->correo || $usuarioActual['usuario'] != $usuario->usuario) {
            Usuario::updateUsuario($this->conn, $usuario);
        }

        if ($personaActual['celular'] != $_POST['celular']) {
            $persona = new Persona();
            $persona->idPersona = $idPersona;
            $persona->celular = $_POST['celular'];
            Persona::updatePersona($this->conn, $persona);
        }

        return json_encode(array('status' => 'success', 'message' => 'Perfil actualizado correctamente'));
    }

    public function cambiarContrasena($datos) {
        $idPersona = $_SESSION['idPersona'];
        $usuarioActual = Usuario::getUsuarioById($this->conn, $idPersona);

        if (!$usuarioActual) {
            return json_encode(array('status' => 'error', 'message' => 'Usuario no encontrado.'));
        }

        if (!password_verify($_POST['contrasenaActual'], $usuarioActual['contrasena'])) {
            return json_encode(array('status' => 'error', 'message' => 'La contraseña actual es incorrecta.'));
        }

        if ($_POST['nuevaContrasena'] !== $_POST['confirmarContrasena']) {
            return json_encode(array('status' => 'error', 'message' => 'La nueva contraseña y la confirmación no coinciden.'));
        }

        if (!$this->validarContrasena($_POST['nuevaContrasena'])) {
            return json_encode(array('status' => 'error', 'message' => 'La nueva contraseña no cumple con los requisitos.'));
        }

        $usuario = new Usuario();
        $usuario->idPersona = $idPersona;
        $usuario->contrasena = password_hash($_POST['nuevaContrasena'], PASSWORD_DEFAULT);
        $usuario->fechaModificacion = date('Y-m-d H:i:s');

        Usuario::updateContrasena($this->conn, $usuario);

        return json_encode(array('status' => 'success', 'message' => 'Contraseña actualizada correctamente.'));
    }

    private function validarContrasena($contrasena) {
        $longitud = (strlen($contrasena) >= 8 && strlen($contrasena) <= 14);
        $mayuscula = preg_match('@[A-Z]@', $contrasena);
        $minuscula = preg_match('@[a-z]@', $contrasena);
        $numero = preg_match('@[0-9]@', $contrasena);
        $especial = preg_match('@[^\w]@', $contrasena);
        return $longitud && $mayuscula && $minuscula && $numero && $especial;
    }

    public function actualizarDireccion($datos) {
        if ($this->validarDireccion($datos)) {
            $idPersona = $_SESSION['idPersona'];
            $direccion = new Direccion();
            $direccion->idPersona = $idPersona;
            $direccion->idTipoViaPcpal = $_POST['tipoVia'];
            $direccion->numViaPcpal = $_POST['numeroViaPrincipal'];
            $direccion->idTipoViaSec = $_POST['tipoViaSecundaria'];
            $direccion->numViaSec = $_POST['numeroViaSecundaria'];
            $direccion->numCasa = $_POST['numeroCasa'];

            Direccion::updateDireccion($this->conn, $direccion);

            return json_encode(array('status' => 'success', 'message' => 'Dirección actualizada correctamente'));
        } else {
            return json_encode(array('status' => 'error', 'message' => 'Error al actualizar la dirección'));
        }
    }

    private function validarPerfil($datos) {
        if (empty($_POST['correo']) || empty($_POST['usuario']) || empty($_POST['celular'])) {
            return false;
        }
        return true;
    }

    private function validarDireccion($datos) {
        if (empty($_POST['tipoVia']) || empty($_POST['numeroViaPrincipal']) || empty($_POST['tipoViaSecundaria']) || empty($_POST['numeroViaSecundaria']) || empty($_POST['numeroCasa'])) {
            return false;
        }
        return true;
    }
}