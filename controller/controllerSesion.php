<?php
// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivo de conexión a la base de datos
include_once '../model/conexion.php';
// Incluir la entidad Usuario
include_once '../model/entities/Usuario.php';

$response = array(); // Inicializar el array de respuesta

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si los datos esperados están presentes en el POST
    $usuario = isset($_POST['usuarioInicio']) ? $_POST['usuarioInicio'] : '';
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
    $idTipoUsuario = isset($_POST['recordar']) ? $_POST['recordar'] : '';

    // Si faltan datos, mostrar un mensaje de error y salir
    if (empty($usuario) || empty($contrasena) || empty($idTipoUsuario)) {
        $response['status'] = 'error';
        $response['code'] = 1; // Código de error para campos obligatorios no completados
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
        $response['code'] = 2; // Código de error para usuario incorrecto
        $response['message'] = 'Usuario incorrecto.';
        echo json_encode($response);
        exit();
    }

    // Verificar si la contraseña es incorrecta
    if (!password_verify($contrasena, $usuarioData['contrasena'])) {
        $response['status'] = 'error';
        $response['code'] = 3; // Código de error para contraseña incorrecta
        $response['message'] = 'Contraseña incorrecta.';
        echo json_encode($response);
        exit();
    }

    // Verificar si el tipo de usuario seleccionado no corresponde
    if ($usuarioData['idTipoUsuario'] != $idTipoUsuario) {
        $response['status'] = 'error';
        $response['code'] = 4; // Código de error para tipo de usuario incorrecto
        $response['message'] = 'El tipo de usuario seleccionado no corresponde.';
        echo json_encode($response);
        exit();
    }

    // Guardar datos en la sesión
    $_SESSION['idUsuario'] = $usuarioData['idUsuario'];
    $_SESSION['idPersona'] = $usuarioData['idPersona'];
    
    // Mensajes de depuración
    error_log('Usuario autenticado. idUsuario: ' . $usuarioData['idUsuario'] . ', idPersona: ' . $usuarioData['idPersona'] . ', idRol: ' . $usuarioData['idRol']);
    error_log('Contenido de la sesión: ' . print_r($_SESSION, true)); // Imprimir el contenido de la sesión
    
    // Si todo está correcto, configurar la respuesta para redirigir
    $_SESSION['loggedin'] = true;
    $response['status'] = 'success';
    $response['idUsuario'] = $usuarioData['idUsuario']; // Agregar el idUsuario a la respuesta
    $response['idPersona'] = $usuarioData['idPersona']; // Agregar el idPersona a la respuesta
    switch ($usuarioData['idRol']) {
        case 1: // Administrador
            $response['redirectUrl'] = '/loto/view/admin/admin.php';
            break;
        case 2: // Cajero
            $response['redirectUrl'] = '/loto/view/ventas/cajero/cajero.php';
            break;                    
        case 3: // Operador
            $response['redirectUrl'] = '/loto/view/logistica/logistica.php';
            break;
        case 4: // Cliente
            $response['redirectUrl'] = '/loto/view/ventas/cliente/cliente.php';
            break;
        default:
            // En caso de un tipo de usuario desconocido, redirigir a una página de error o a una página por defecto
            $response['redirectUrl'] = '/loto/view/include/404.php';
            break;
    }
    echo json_encode($response);
    exit();
}
