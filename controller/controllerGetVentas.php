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
        SELECT c.idCompra, c.fechaCompra, SUM(pr.valorProducto) AS Valor_Producto 
        FROM compra c
        INNER JOIN empleado e ON c.idEmpleado = e.idEmpleado
        INNER JOIN persona p ON p.idPersona = e.idPersona
        INNER JOIN producto pr ON pr.idProducto = c.idProducto
        WHERE p.idPersona = :idPersona
        GROUP BY c.idCompra, c.fechaCompra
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
