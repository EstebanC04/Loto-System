<?php
session_start();
include_once '../model/conexion.php';

if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

$idPersona = $_SESSION['idPersona'];

try {
    $sql = "SELECT c.idCompra , c.fechaCompra, sum(pr.valorProducto) as Valor_Producto 
            FROM compra c
            INNER JOIN empleado e ON c.idEmpleado =  e.idEmpleado
            INNER JOIN persona p ON p.idPersona = e.idPersona
            inner join producto pr on pr.idProducto = c.idProducto
            WHERE p.idPersona = :idPersona";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idPersona', $idPersona);
    $stmt->execute();
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(array('success' => true, 'data' => $ventas));
} catch (PDOException $e) {
    echo json_encode(array('success' => false, 'message' => 'Error al obtener las ventas: ' . $e->getMessage()));
}
?>

