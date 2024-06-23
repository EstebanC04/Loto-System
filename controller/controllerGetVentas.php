<?php
session_start();
include_once '../model/conexion.php';

if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

$idPersona = $_SESSION['idPersona'];

try {
    // Consulta SQL ajustada
    $sql = "
       SELECT f.idFactura, f.fechaFactura, f.totalFactura, e.fechaEnvio, es.estadoEnvio
        FROM factura f
        JOIN envio e ON f.idEnvio = e.idEnvio
        JOIN estadoenvio es ON e.idEstadoEnvio = es.idEstadoEnvio
        JOIN compra c ON f.idFactura = c.idFactura
        JOIN cliente cl ON c.idCliente = cl.idCliente
        WHERE cl.idPersona = :idPersona
        GROUP BY f.idFactura, f.fechaFactura, e.fechaEnvio, es.estadoEnvio
        ORDER BY f.fechaFactura DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
    $stmt->execute();
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(array('success' => true, 'data' => $ventas));
} catch (PDOException $e) {
    echo json_encode(array('success' => false, 'message' => 'Error al obtener las ventas: ' . $e->getMessage()));
}
?>
