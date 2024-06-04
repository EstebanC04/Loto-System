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
    // Verificar si se ha enviado una imagen y si se ha proporcionado una categoría
    if (!empty($_FILES['imagen']['name']) && !empty($_POST['categoria'])) {
        // Obtener datos del formulario
        $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_STRING);
        $imagen = $_FILES['imagen'];

        // Depuración: Imprimir los datos del formulario
        error_log("Datos del formulario recibidos: Categoría: $categoria, Imagen: " . $imagen['name']);

        // Verificar si la categoría ya existe
        $existingCategory = Categoria::getCategoriaByName($conn, $categoria);
        if ($existingCategory) {
            // Devolver un mensaje de error si la categoría ya existe
            echo json_encode(array("error" => "La categoría ya existe"));
            exit;
        }

        // Establecer el ID del estado predeterminado
        $idEstadoPredeterminado = 1;

        // Crear objeto Categoria con los datos recibidos
        $newCategoria = new Categoria();
        $newCategoria->categoria = $categoria;
        $newCategoria->imagen = $imagen;
        $newCategoria->idEstado = $idEstadoPredeterminado; // Establecer el estado predeterminado

        // Insertar la nueva categoría en la base de datos
        $inserted = $newCategoria->insertCategoria($conn);

        // Depuración: Verificar si la inserción fue exitosa
        error_log("Resultado de la inserción: " . var_export($inserted, true));

        // Verificar si la inserción fue exitosa
        if ($inserted) {
            // Mover la imagen a la carpeta de destino
            $target_dir = "/loto/assets/images/categorias/";
            $target_file = $target_dir . basename($imagen["name"]);
            if (move_uploaded_file($imagen["tmp_name"], $_SERVER['DOCUMENT_ROOT'] . $target_file)) {
                // Devolver un mensaje de éxito
                echo json_encode(array("success" => "Categoría insertada correctamente"));
            } else {
                // Devolver un mensaje de error si el movimiento de la imagen falló
                echo json_encode(array("error" => "Error al mover la imagen"));
            }
        } else {
            // Devolver un mensaje de error si la inserción falló
            echo json_encode(array("error" => "Error al insertar la categoría"));
        }
    } else {
        // Si no se proporcionó una imagen o una categoría, devolver un mensaje de error
        echo json_encode(array("error" => "Debe proporcionar una categoría y una imagen"));
    }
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

// Lógica para manejar la solicitud de obtener una categoría por su ID
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getCategoria') {
    $idCategoria = filter_input(INPUT_GET, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);
    if ($idCategoria !== false && $idCategoria !== null) {
        $categoria = Categoria::getCategoriaById($conn, $idCategoria);
        echo json_encode($categoria);
    } else {
        echo json_encode(array("error" => "ID de categoría no proporcionado"));
    }
    exit;
}

// Lógica para manejar la solicitud de obtener todos los estados
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getEstados') {
    $estados = Estado::getAllEstados($conn);
    echo json_encode($estados);
    exit;
}

// Lógica para manejar la solicitud de editar una categoría
if ($request_method == "POST" && filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING) == 'editCategoria') {
    $idCategoria = filter_input(INPUT_POST, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);
    $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_STRING);
    $idEstado = filter_input(INPUT_POST, 'idEstado', FILTER_SANITIZE_NUMBER_INT);
    
    if ($idCategoria && $categoria && $idEstado) {
        $editCategoria = new Categoria();
        $editCategoria->idCategoria = $idCategoria;
        $editCategoria->categoria = $categoria;
        $editCategoria->idEstado = $idEstado;
        
        if (!empty($_FILES['imagen']['name'])) {
            $imagen = $_FILES['imagen'];
            $rutaImagen = '/loto/assets/images/categorias/' . $editCategoria->categoria . '.' . pathinfo($imagen['name'], PATHINFO_EXTENSION);
            move_uploaded_file($imagen['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $rutaImagen);
            $editCategoria->imagen = $rutaImagen;
        }
        
        $edited = $editCategoria->updateCategoria($conn);
        echo json_encode(array("edited" => $edited));
    } else {
        echo json_encode(array("error" => "Datos incompletos"));
    }
    exit;
}