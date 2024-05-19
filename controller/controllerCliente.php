<?php
include __DIR__ . '/../model/conexion.php';
include __DIR__ . '/../model/entities/Producto.php';
include __DIR__ . '/../model/entities/Categoria.php';



$request_method = filter_input(INPUT_SERVER, 'REQUEST_METHOD', FILTER_SANITIZE_STRING);

// Lógica para manejar la solicitud de obtener productos filtrados
if ($request_method == "GET" && filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) == 'getFilteredProducts') {
    // Obtener los parámetros de búsqueda, categoría y precio
    $search = filter_input(INPUT_GET, 'search', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_GET, 'category', FILTER_SANITIZE_NUMBER_INT);
    $price = filter_input(INPUT_GET, 'price', FILTER_SANITIZE_STRING);
    $sortOption = filter_input(INPUT_GET, 'sortOption', FILTER_SANITIZE_STRING); // Obtener la opción de orden

    // Aplicar los filtros y obtener los productos filtrados
    $productos = Producto::getFilteredProducts($conn, $search, $category, $price, $sortOption);
    
    // Convertir el array de productos a JSON
    $productos_json = json_encode($productos);

    // Configurar la cabecera Content-Type
    header('Content-Type: application/json');

    // Devolver la respuesta JSON
    echo $productos_json;
    exit;
}
