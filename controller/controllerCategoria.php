<?php

include '../model/entities/Categoria.php';
include '../model/entities/Producto.php';
include '../model/conexion.php';

// Usando filter_input para acceder a los datos de $_SERVER y $_GET de manera segura

$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD', FILTER_SANITIZE_STRING);

if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getCategorias') {
    // Obtener todas las categorías
    $categorias = Categoria::getAllCategorias($conn);
    // Convertir el array de categorías a JSON y devolverlo
    echo json_encode($categorias);
    exit;
}

// Lógica para manejar la solicitud de obtener productos por categoría
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getProductosByCategoria') {
    // Verificar si se proporcionó un ID de categoría
    $idCategoria = filter_input(INPUT_GET, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);
    if ($idCategoria !== false && $idCategoria !== null) {
        // Obtener productos por categoría
        $productos = Producto::getProductosByCategoria($conn, $idCategoria);
        // Convertir el array de productos a JSON y devolverlo
        echo json_encode($productos);
        exit;
    } else {
        // Si no se proporcionó un ID de categoría, devolver un mensaje de error
        echo json_encode(array("error" => "ID de categoría no proporcionado"));
        exit;
    }
}

// Lógica para manejar la solicitud de insertar una nueva categoría
if ($request_method == "POST" && filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING) == 'insertCategoria') {
    // Obtener datos del formulario
    $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_STRING);
    $imagen = filter_input(INPUT_POST, 'imagen', FILTER_SANITIZE_STRING);
    $idEstado = filter_input(INPUT_POST, 'idEstado', FILTER_SANITIZE_NUMBER_INT);

    // Crear objeto Categoria con los datos recibidos
    $newCategoria = new Categoria();
    $newCategoria->categoria = $categoria;
    $newCategoria->imagen = $imagen;
    $newCategoria->idEstado = $idEstado;

    // Insertar la nueva categoría en la base de datos
    $inserted = $newCategoria->insertCategoria($conn);

    // Devolver el resultado de la inserción
    echo json_encode(array("inserted" => $inserted));
    exit;
}

// Lógica para manejar la solicitud de editar una categoría
if ($request_method == "POST" && filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING) == 'editCategoria') {
    // Obtener datos del formulario
    $idCategoria = filter_input(INPUT_POST, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);
    $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_STRING);
    $imagen = filter_input(INPUT_POST, 'imagen', FILTER_SANITIZE_STRING);
    $idEstado = filter_input(INPUT_POST, 'idEstado', FILTER_SANITIZE_NUMBER_INT);

    // Crear objeto Categoria con los datos recibidos
    $editCategoria = new Categoria();
    $editCategoria->idCategoria = $idCategoria;
    $editCategoria->categoria = $categoria;
    $editCategoria->imagen = $imagen;
    $editCategoria->idEstado = $idEstado;

    // Editar la categoría en la base de datos
    $edited = $editCategoria->editCategoria($conn);

    // Devolver el resultado de la edición
    echo json_encode(array("edited" => $edited));
    exit;
}

// Lógica para manejar la solicitud de inactivar una categoría
if ($request_method == "POST" && filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING) == 'inactiveCategoria') {
    // Obtener ID de la categoría a inactivar
    $idCategoria = filter_input(INPUT_POST, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);

    // Inactivar la categoría en la base de datos
    $inactive = Categoria::inactiveCategoria($conn, $idCategoria);

    // Devolver el resultado de la inactivación
    echo json_encode(array("inactive" => $inactive));
    exit;
}

// Lógica para obtener un estado por su ID
function getEstadoById($conn, $idEstado) {
    // Consulta SQL para obtener un estado por su ID
    $sql = "SELECT * FROM estado WHERE idEstado = :idEstado";
    
    // Preparar la consulta
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bindParam(':idEstado', $idEstado, PDO::PARAM_INT);
    
    // Ejecutar la consulta
    $stmt->execute();
    
    // Obtener resultados como un array asociativo
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Crear objeto Estado con los datos obtenidos
    $estado = new Estado($result['idEstado'], $result['estado']);

    // Devolver el objeto Estado
    return $estado;
}
