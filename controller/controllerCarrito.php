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

// Función para eliminar un producto del carrito
function eliminarDelCarrito($idProducto) {
    // Verificar si el carrito existe y si el producto está en el carrito
    if (isset($_SESSION['carrito'][$idProducto])) {
        // Eliminar el producto del carrito
        unset($_SESSION['carrito'][$idProducto]);
    }
}

// Función para vaciar el carrito
function vaciarCarrito() {
    // Eliminar todos los productos del carrito
    unset($_SESSION['carrito']);
}

