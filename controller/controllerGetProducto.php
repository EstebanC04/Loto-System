<?php
session_start();
include_once '../model/conexion.php';

// Verificar si el usuario está autenticado, en este caso con $_SESSION
if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

try {
    $sql = "SELECT idProducto, nombreProducto, precioProducto FROM producto";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(array('success' => true, 'data' => $productos));
} catch (PDOException $e) {
    echo json_encode(array('success' => false, 'message' => 'Error al obtener los productos: ' . $e->getMessage()));
}
?>

