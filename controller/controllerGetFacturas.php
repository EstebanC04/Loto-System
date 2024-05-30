<?php
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Factura.php';
require_once __DIR__ . '/../model/entities/Envio.php';
require_once __DIR__ . '/../model/entities/EstadoEnvio.php';

session_start();

if (!isset($_SESSION['idPersona'])) {
    echo json_encode([]);
    exit;
}

$idPersona = $_SESSION['idPersona'];

try {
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
    $stmt->bindParam(':idPersona', $idPersona);
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatear el valor de totalFactura como moneda
    foreach ($facturas as &$factura) {
        $factura['totalFactura'] = number_format($factura['totalFactura'], 2, '.', ',');
    }
    unset($factura); // Esto es importante para evitar errores en futuras iteraciones
    
    echo json_encode($facturas);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
