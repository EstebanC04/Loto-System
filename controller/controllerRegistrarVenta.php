<?php
session_start();

include '../model/entities/Producto.php';
include '../model/entities/Categoria.php';
include '../model/entities/Almacen.php';
include '../model/conexion.php';

if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

$idPersona = $_SESSION['idPersona'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $producto = $_POST['producto']; // Asegúrate de que 'productos' es un array de IDs de productos
        $conn->beginTransaction();

        // Insertar en la tabla 'compra'
        $sql = "INSERT INTO compra (idEmpleado, fechaCompra) VALUES ((SELECT idEmpleado FROM empleado WHERE idPersona = :idPersona), NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
        $stmt->execute();
        
        $idCompra = $conn->lastInsertId();

        // Insertar en la tabla 'compra_producto' (relación entre compra y producto)
        foreach ($productos as $idProducto) {
            $sql = "INSERT INTO compra_producto (idCompra, idProducto) VALUES (:idCompra, :idProducto)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idCompra', $idCompra, PDO::PARAM_INT);
            $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
            $stmt->execute();
        }

        $conn->commit();
        echo json_encode(array('success' => true, 'message' => 'Venta registrada con éxito.'));
    } catch (PDOException $e) {
        $conn->rollBack();
        echo json_encode(array('success' => false, 'message' => 'Error al registrar la venta: ' . $e->getMessage()));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido.'));
}
?>
