<?php
// Importar las clases necesarias
include __DIR__ . '/../model/conexion.php';
include __DIR__ .require_once '/../model/entities/Usuario.php';
include __DIR__ .require_once '/../model/entities/Persona.php';
include __DIR__ .require_once '/../model/entities/Direccion.php';

class ControllerClientePerfil {
    public function actualizarPerfil($datos) {
        // Validar los datos del formulario
        if ($this->validarPerfil($datos)) {
            // Obtener los datos del formulario
            $idPersona = $_SESSION['idPersona'];
            $usuario = new Usuario();
            $usuario->idPersona = $idPersona;
            $usuario->correo = $_POST['correo'];
            $usuario->usuario = $_POST['usuario'];
            $usuario->fechaModificacion = date('Y-m-d H:i:s');

            $persona = new Persona();
            $persona->idPersona = $idPersona;
            $persona->celular = $_POST['celular'];

            // Actualizar los datos en la base de datos
            Usuario::updateUsuario($conn, $usuario);
            Persona::updatePersona($conn, $persona);

            return "Perfil actualizado correctamente";
        } else {
            return "Error al actualizar el perfil";
        }
    }

    public function cambiarContrasena($datos) {
        // Validar los datos del formulario
        if ($this->validarContrasena($datos)) {
            // Obtener los datos del formulario
            $idPersona = $_SESSION['idPersona'];
            $usuario = new Usuario();
            $usuario->idPersona = $idPersona;
            $usuario->contrasena = password_hash($_POST['nuevaContrasena'], PASSWORD_DEFAULT);
            $usuario->fechaModificacion = date('Y-m-d H:i:s');

            // Actualizar la contraseña en la base de datos
            Usuario::updateUsuario($conn, $usuario);

            return "Contraseña cambiada correctamente";
        } else {
            return "Error al cambiar la contraseña";
        }
    }

    public function actualizarDireccion($datos) {
        // Validar los datos del formulario
        if ($this->validarDireccion($datos)) {
            // Obtener los datos del formulario
            $idPersona = $_SESSION['idPersona'];
            $direccion = new Direccion();
            $direccion->idPersona = $idPersona;
            $direccion->idTipoViaPcpal = $_POST['tipoVia'];
            $direccion->numViaPcpal = $_POST['numeroViaPrincipal'];
            $direccion->idTipoViaSec = $_POST['tipoViaSecundaria'];
            $direccion->numViaSec = $_POST['numeroViaSecundaria'];
            $direccion->numCasa = $_POST['numeroCasa'];

            // Actualizar la dirección en la base de datos
            Direccion::updateDireccion($conn, $direccion);

            return "Dirección actualizada correctamente";
        } else {
            return "Error al actualizar la dirección";
        }
    }

    private function validarPerfil($datos) {
        // Aquí se pueden realizar las validaciones necesarias para el perfil
        // Por ejemplo, validar que el correo y el usuario no estén vacíos
        if (empty($_POST['correo']) || empty($_POST['usuario']) || empty($_POST['celular'])) {
            return false;
        }
        return true;
    }

    private function validarContrasena($datos) {
        // Aquí se pueden realizar las validaciones necesarias para la contraseña
        // Por ejemplo, validar que la contraseña nueva no sea igual a la actual
        if ($_POST['nuevaContrasena'] == $_POST['contrasenaActual']) {
            return false;
        }
        return true;
    }

    private function validarDireccion($datos) {
        // Aquí se pueden realizar las validaciones necesarias para la dirección
        // Por ejemplo, validar que los campos no estén vacíos
        if (empty($_POST['tipoVia']) || empty($_POST['numeroViaPrincipal']) || empty($_POST['tipoViaSecundaria']) || empty($_POST['numeroViaSecundaria']) || empty($_POST['numeroCasa'])) {
            return false;
        }
        return true;
    }
}

// Crear una instancia del controlador para su uso
$controller = new ControllerClientePerfil();
