<?php
// Iniciar sesión
session_start();

// Incluir archivo de conexión a la base de datos
include_once '../model/conexion.php';
// Incluir la entidad Usuario
include_once '../model/entities/Usuario.php';

$response = array(); // Inicializar el array de respuesta

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si los datos esperados están presentes en el POST
    $usuario = isset($_POST['usuarioInicio']) ? $_POST['usuarioInicio'] : ''; // Cambio aquí
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
    $idTipoUsuario = isset($_POST['recordar']) ? $_POST['recordar'] : '';

    // Si faltan datos, mostrar un mensaje de error y salir
    if (empty($usuario) || empty($contrasena) || empty($idTipoUsuario)) {
        $response['status'] = 'error';
        $response['message'] = 'Los campos usuario, contraseña y tipo de usuario son obligatorios.';
        echo json_encode($response);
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
        $response['status'] = 'error';
        $response['message'] = 'Usuario incorrecto.';
        echo json_encode($response);
        exit();
    }

    // Verificar si la contraseña es incorrecta
    if (!password_verify($contrasena, $usuarioData['contrasena'])) {
        $response['status'] = 'error';
        $response['message'] = 'Contraseña incorrecta.';
        echo json_encode($response);
        exit();
    }

    // Verificar si el tipo de usuario seleccionado no corresponde
    if ($usuarioData['idTipoUsuario'] != $idTipoUsuario) {
        $response['status'] = 'error';
        $response['message'] = 'El tipo de usuario seleccionado no corresponde.';
        echo json_encode($response);
        exit();
    }

    // Si todo está correcto, configurar la respuesta para redirigir
    $response['status'] = 'success';
    $response['redirectUrl'] = '/loto/view/admin/admin.php';
    echo json_encode($response);
    exit();
}
