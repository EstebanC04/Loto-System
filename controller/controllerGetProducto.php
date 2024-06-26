<?php
// Incluir la configuración de conexión a la base de datos y cualquier archivo necesario
include '../model/entities/Producto.php';
include '../model/conexion.php'; // Asegúrate de que la ruta sea correcta según tu estructura de archivos

// Inicializar un array para almacenar la respuesta
$response = array();

try {
    // Consulta SQL para obtener los productos
    $sql = "SELECT idProducto, producto, valorProducto FROM producto";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Preparar la respuesta en formato JSON
    $response['success'] = true;
    $response['data'] = $productos;
} catch (PDOException $e) {
    // En caso de error, preparar una respuesta de error
    $response['success'] = false;
    $response['message'] = 'Error al obtener los productos: ' . $e->getMessage();
}

// Devolver la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
