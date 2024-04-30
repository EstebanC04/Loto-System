<?php
// Iniciar sesión
session_start();

// Incluir archivo de conexión a la base de datos
include_once '../model/conexion.php';
// Incluir la entidad Usuario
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

    // Consultar usuario en la base de datos
    $query = "SELECT * FROM usuario WHERE usuario = :usuario";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();
    $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si el usuario no existe
    if (!$usuarioData) {
        echo "Usuario incorrecto.";
        exit();
    }

    // Verificar si la contraseña es incorrecta
    if (!password_verify($contrasena, $usuarioData['contrasena'])) {
        echo "Contraseña incorrecta.";
        exit();
    }

    // Verificar si el tipo de usuario seleccionado no corresponde
    if ($usuarioData['idTipoUsuario'] != $idTipoUsuario) {
        echo "El tipo de usuario seleccionado no corresponde.";
        exit();
    }

    // Obtener el ID de rol del usuario
    $idRol = $usuarioData['idRol'];

    // Redireccionar según el rol del usuario
    switch ($idRol) {
        case 1:
            // Redireccionar al front de Superuser
            header("Location: /ruta/a/la/pagina/superuser.php");
            exit();
        case 2:
            // Redireccionar al front de Ventas Cajero
            header("Location: /ruta/a/la/pagina/ventas_cajero.php");
            exit();
        case 3:
            // Redireccionar al front de Envíos Operador
            header("Location: /ruta/a/la/pagina/envios_operador.php");
            exit();
        case 4:
            // Redireccionar al front de Cliente
            header("Location: /ruta/a/la/pagina/cliente.php");
            exit();
        default:
            echo "Rol no reconocido.";
            exit();
    }
}
?>
