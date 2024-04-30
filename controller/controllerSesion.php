<?php
include_once '../model/entities/Usuario.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si los datos esperados están presentes en el POST
    $usuario = isset($_POST['usuario']) ? $_POST['usuario'] : '';
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
    $idTipoUsuario = isset($_POST['recordar']) ? $_POST['recordar'] : '';

    // Si faltan datos, mostrar un mensaje de error y salir
    if (empty($usuario) || empty($contrasena) || empty($idTipoUsuario)) {
        echo "Error: Los campos usuario, contraseña y tipo de usuario son obligatorios.";
        exit();
    }

    include '../model/conexion.php';
    // Validar las credenciales del usuario
    $usuarioData = Usuario::verificarCredenciales($conn, $usuario, $contrasena);

    if (!$usuarioData) {
        echo "Usuario no existe";
    } else {
        // Validar la contraseña
        if (!password_verify($contrasena, $usuarioData['contrasena'])) {
            echo "Contraseña incorrecta";
        } else {
            // Validar el tipo de usuario
            if ($usuarioData['idTipoUsuario'] != $idTipoUsuario) {
                echo "El usuario no corresponde con el tipo de usuario seleccionado";
            } else {
                echo "Inicio de sesión exitoso"; // Aquí puedes redirigir al usuario a la página de inicio o hacer cualquier otra acción necesaria
            }
        }
    }
}
