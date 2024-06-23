<?php
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Factura.php';
require_once __DIR__ . '/../model/entities/Envio.php';
require_once __DIR__ . '/../model/entities/EstadoEnvio.php';
require_once __DIR__ . '/../model/entities/Empleado.php';

session_start();

try {
    // Asegúrate de que $conn está establecido y es una instancia válida de PDO
    if (!$conn) {
        throw new Exception("No se pudo establecer la conexión a la base de datos.");
    }

    // Obtener el ID de la persona logueada desde la sesión
    $idPersona = $_SESSION['idPersona'];

    // Obtener el ID del empleado asociado a la persona logueada
    $sqlEmpleado = "SELECT idEmpleado FROM empleado WHERE idPersona = :idPersona";
    $stmtEmpleado = $conn->prepare($sqlEmpleado);
    $stmtEmpleado->bindParam(':idPersona', $idPersona);
    $stmtEmpleado->execute();
    $empleado = $stmtEmpleado->fetch(PDO::FETCH_ASSOC);

    if (!$empleado) {
        throw new Exception("No se pudo encontrar el empleado asociado a la persona logueada.");
    }

    $idEmpleado = $empleado['idEmpleado'];

    // Modificar la consulta SQL para filtrar por el empleado
    $sql = "
       SELECT f.idFactura, f.fechaFactura, f.totalFactura, e.fechaEnvio, es.estadoEnvio
        FROM factura f
        JOIN envio e ON f.idEnvio = e.idEnvio
        JOIN estadoenvio es ON e.idEstadoEnvio = es.idEstadoEnvio
        JOIN compra c ON f.idFactura = c.idFactura
        JOIN empleado em ON c.idEmpleado = em.idEmpleado
        JOIN persona pr ON em.idPersona = pr.idPersona
        WHERE pr.idPersona = :idPersona 
        GROUP BY f.idFactura, f.fechaFactura, f.totalFactura, e.fechaEnvio, es.estadoEnvio
        ORDER BY f.fechaFactura DESC;

    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idEmpleado', $idEmpleado);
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
