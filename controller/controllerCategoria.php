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
