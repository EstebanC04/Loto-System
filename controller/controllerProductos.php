<?php

include '../model/entities/Producto.php';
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

