<?php
require_once __DIR__ . '/../model/conexion.php';
require_once __DIR__ . '/../model/entities/Compra.php';

$idFactura = isset($_GET['idFactura']) ? $_GET['idFactura'] : 0;

try {
$sql = "
        SELECT  c.idCompra, c.idProducto, c.cantProducto, c.idTipoCompra,
                p.producto, p.imagen, p.valorProducto, SUM(p.valorProducto * c.cantProducto) AS totalCompra
        FROM compra c
        LEFT JOIN producto p ON c.idProducto = p.idProducto
        WHERE idFactura = :idFactura
        GROUP BY c.idCompra, c.idProducto, c.cantProducto, c.idTipoCompra, p.producto, p.imagen, p.valorProducto
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idFactura', $idFactura);
    $stmt->execute();
    $compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($compras as &$compra) {
        $compra['valorProducto'] = number_format($compra['valorProducto'], 2, '.', ',');
        $compra['totalCompra'] = number_format($compra['totalCompra'], 2, '.', ',');
    }
    unset($compra); // Esto es importante para evitar errores en futuras iteraciones



    echo json_encode($compras);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
