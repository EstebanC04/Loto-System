<?php

include '../model/entities/Producto.php';
include '../model/entities/Categoria.php';
include '../model/entities/Almacen.php';
include '../model/conexion.php';

$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD', FILTER_SANITIZE_STRING);

// Lógica para manejar la solicitud de obtener productos filtrados
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getFilteredProducts') {
    // Obtener los parámetros de búsqueda, categoría y precio
    $search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_GET, 'category', FILTER_SANITIZE_NUMBER_INT);
    $price = filter_input(INPUT_GET, 'price', FILTER_SANITIZE_STRING);

    // Pasar valores predeterminados o nulos para los parámetros no utilizados
    $sortOption = null; // Aquí podrías definir la opción de orden si es necesario

    // Aplicar los filtros y obtener los productos filtrados
    $productos = Producto::getFilteredProducts($conn, $search, $category, $price, $sortOption);

    // Convertir el array de productos a JSON y devolverlo
    echo json_encode($productos);
    exit;
}

// Lógica para manejar la solicitud de obtener un producto
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getProducto') {
    $idProducto = filter_input(INPUT_GET, 'idProducto', FILTER_SANITIZE_NUMBER_INT);
    $producto = Producto::getProducto($conn, $idProducto);
    echo json_encode($producto);
    exit;
}

// Lógica para manejar la solicitud de obtener categorías
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getCategorias') {
    $categorias = Categoria::getAllCategorias($conn);
    echo json_encode($categorias);
    exit;
}

// Lógica para manejar la solicitud de obtener almacenes
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getAlmacenes') {
    $almacenes = Almacen::getAllAlmacenes($conn);
    echo json_encode($almacenes);
    exit;
}

// Lógica para manejar la solicitud de editar un producto
if ($request_method == "POST" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'editProducto') {
    $producto = new Producto();
    $producto->idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_SANITIZE_NUMBER_INT);
    $producto->producto = filter_input(INPUT_POST, 'producto', FILTER_SANITIZE_STRING);
    $producto->valorProducto = filter_input(INPUT_POST, 'valorProducto', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $producto->cantProducto = filter_input(INPUT_POST, 'cantProducto', FILTER_SANITIZE_NUMBER_INT);
    $producto->idAlmacen = filter_input(INPUT_POST, 'idAlmacen', FILTER_SANITIZE_NUMBER_INT);
    $producto->idCategoria = filter_input(INPUT_POST, 'idCategoria', FILTER_SANITIZE_NUMBER_INT);

    if (!empty($_FILES['imagen']['name'])) {
        // Procesar la imagen y guardar la ruta
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file);
        $producto->imagen = $target_file;
    } else {
        $producto->imagen = filter_input(INPUT_POST, 'current_imagen', FILTER_SANITIZE_STRING);
    }

    $result = $producto->updateProducto($conn);
    echo json_encode(['edited' => $result]);
    exit;
}
