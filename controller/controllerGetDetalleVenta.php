<?php
session_start();
include_once '../../../model/conexion.php';

if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

if (!isset($_GET['idVenta'])) {
    echo json_encode(array('success' => false, 'message' => 'ID de venta no proporcionado.'));
    exit;
}

$idVenta = $_GET['idVenta'];

try {
    $sql = "SELECT vd.idProducto, p.nombre AS nombreProducto, vd.cantidad, vd.precioUnitario
            FROM venta_detalle vd
            INNER JOIN producto p ON vd.idProducto = p.idProducto
            WHERE vd.idVenta = :idVenta";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idVenta', $idVenta);
    $stmt->execute();
    $detalleVenta = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(array('success' => true, 'data' => $detalleVenta));
} catch (PDOException $e) {
    echo json_encode(array('success' => false, 'message' => 'Error al obtener los detalles de la venta: ' . $e->getMessage()));
}
?>
