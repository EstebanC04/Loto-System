<?php

session_start();

// Función para agregar un producto al carrito
function agregarAlCarrito($idProducto, $cantidad) {
    // Verificar si el carrito ya existe en la sesión
    if (!isset($_SESSION['carrito'])) {
        // Si no existe, inicializar el carrito como un array vacío
        $_SESSION['carrito'] = array();
    }

    // Verificar si el producto ya está en el carrito
    if (isset($_SESSION['carrito'][$idProducto])) {
        // Si está, actualizar la cantidad
        $_SESSION['carrito'][$idProducto] += $cantidad;
    } else {
        // Si no está, agregar el producto al carrito
        $_SESSION['carrito'][$idProducto] = $cantidad;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    if ($action == 'agregar') {
        $idProducto = $_POST['idProducto'];
        $cantidad = $_POST['cantidad'];
        agregarAlCarrito($idProducto, $cantidad);
        echo json_encode(array('status' => 'success', 'message' => 'Producto agregado al carrito'));
    }
    // Otras acciones pueden manejarse aquí
}
