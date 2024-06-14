<?php
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Factura.php';
require_once __DIR__ . '/../model/entities/Envio.php';
require_once __DIR__ . '/../model/entities/EstadoEnvio.php';

try {
    // Asegúrate de que $conn está establecido y es una instancia válida de PDO
    if (!$conn) {
        throw new Exception("No se pudo establecer la conexión a la base de datos.");
    }

    $sql = "
        SELECT f.idFactura, f.fechaFactura, f.totalFactura, e.fechaEnvio, es.estadoEnvio
        FROM factura f
        JOIN envio e ON f.idEnvio = e.idEnvio
        JOIN estadoenvio es ON e.idEstadoEnvio = es.idEstadoEnvio
        JOIN compra c ON f.idFactura = c.idFactura
        JOIN cliente cl ON c.idCliente = cl.idCliente
        GROUP BY f.idFactura, f.fechaFactura, e.fechaEnvio, es.estadoEnvio
        ORDER BY f.fechaFactura DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatear el valor de totalFactura como moneda
    foreach ($facturas as &$factura) {
        $factura['totalFactura'] = number_format($factura['totalFactura'], 2, '.', ',');
    }
    unset($factura); // Esto es importante para evitar errores en futuras iteraciones

    echo json_encode($facturas);
} catch (PDOException $e) {
    echo json_encode(["error" => "Error: " . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(["error" => "Error: " . $e->getMessage()]);
}
