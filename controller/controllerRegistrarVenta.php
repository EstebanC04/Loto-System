<?php
require_once 'db_connection.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $productos = $_POST['productos'];

        if (!is_array($productos) || empty($productos)) {
            echo json_encode(array('success' => false, 'message' => 'No se han recibido productos válidos.'));
            exit;
        }

        $conn->beginTransaction();

        // Insertar la factura (ejemplo de inserción, ajustar según tu lógica)
        $sql = "INSERT INTO factura (totalProductos, totalFactura, fechaFactura, idEnvio) VALUES (:totalProductos, :totalFactura, NOW(), :idEnvio)";
        $stmt = $conn->prepare($sql);
        $totalProductos = count($productos); // Ejemplo, ajustar según tu lógica real
        $totalFactura = 0; // Calcular el total de la factura según los productos vendidos
        $idEnvio = 1; // Ejemplo, ajustar según tu lógica
        $stmt->bindParam(':totalProductos', $totalProductos, PDO::PARAM_INT);
        $stmt->bindParam(':totalFactura', $totalFactura, PDO::PARAM_INT);
        $stmt->bindParam(':idEnvio', $idEnvio, PDO::PARAM_INT);
        $stmt->execute();
        $idFactura = $conn->lastInsertId();

        // Insertar cada compra asociada a la factura
        foreach ($productos as $producto) {
            $idProducto = $producto['id'];
            $cantidad = $producto['cantidad'];

            $sql = "INSERT INTO compra (idFactura, idProducto, cantProducto, idTipoCompra) VALUES (:idFactura, :idProducto, :cantProducto, 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idFactura', $idFactura, PDO::PARAM_INT);
            $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
            $stmt->bindParam(':cantProducto', $cantidad, PDO::PARAM_INT);
            $stmt->execute();
        }

        $conn->commit();
        echo json_encode(array('success' => true, 'message' => 'Venta registrada con éxito.'));
        exit;
    } catch (PDOException $e) {
        $conn->rollBack();
        echo json_encode(array('success' => false, 'message' => 'Error al registrar la venta: ' . $e->getMessage()));
        exit;
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido.'));
    exit;
}
?>
