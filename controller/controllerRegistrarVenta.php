<?php
session_start();

include '../model/entities/Producto.php';
include '../model/entities/Categoria.php';
include '../model/entities/Almacen.php';
include '../model/entities/Factura.php';
include '../model/entities/Compra.php';
include '../model/conexion.php';

if (!isset($_SESSION['idPersona'])) {
    echo json_encode(array('success' => false, 'message' => 'No se ha iniciado sesión.'));
    exit;
}

$idPersona = $_SESSION['idPersona'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $productos = $_POST['productos']; // Asegúrate de que 'productos' es un array de productos con sus cantidades y precios
        $totalProductos = count($productos);
        $totalFactura = 0;

        // Calcular el total de la factura
        foreach ($productos as $producto) {
            $totalFactura += $producto['precioUnitario'] * $producto['cantidad'];
        }

        // Obtener idEmpleado
        $sql = "SELECT idEmpleado FROM empleado WHERE idPersona = :idPersona";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
        $stmt->execute();
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$empleado) {
            throw new Exception("Empleado no encontrado para la persona con ID $idPersona.");
        }

        $idEmpleado = $empleado['idEmpleado'];

        // Obtener idCliente
        $sql = "SELECT idCliente FROM cliente WHERE idPersona = :idPersona";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
        $stmt->execute();
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        $idCliente = $cliente ? $cliente['idCliente'] : 1; // Si no se encuentra cliente, usar idCliente = 1

        // Verificar que todos los productos existen
        foreach ($productos as $producto) {
            $sql = "SELECT idProducto, cantProducto FROM producto WHERE idProducto = :idProducto";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idProducto', $producto['id'], PDO::PARAM_INT);
            $stmt->execute();
            $productoDB = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$productoDB) {
                throw new Exception("Producto con ID " . $producto['id'] . " no encontrado.");
            }

            if ($productoDB['cantProducto'] < $producto['cantidad']) {
                throw new Exception("No hay suficiente cantidad del producto con ID " . $producto['id'] . ".");
            }
        }

        $conn->beginTransaction();

        // Insertar en la tabla 'factura'
        $sql = "INSERT INTO factura (totalProductos, totalFactura, fechaFactura, idEnvio) VALUES (:totalProductos, :totalFactura, NOW(), :idEnvio)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':totalProductos', $totalProductos, PDO::PARAM_INT);
        $stmt->bindParam(':totalFactura', $totalFactura, PDO::PARAM_STR);
        $idEnvio = 1; // Ajusta este valor según sea necesario
        $stmt->bindParam(':idEnvio', $idEnvio, PDO::PARAM_INT);
        $stmt->execute();
        
        $idFactura = $conn->lastInsertId();

        // Insertar en la tabla 'compra' y actualizar la cantidad de productos
        foreach ($productos as $producto) {
            $sql = "INSERT INTO compra (idFactura, idProducto, cantProducto, idTipoCompra, idEmpleado, idCliente, fechaCompra) VALUES (:idFactura, :idProducto, :cantProducto, :idTipoCompra, :idEmpleado, :idCliente, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idFactura', $idFactura, PDO::PARAM_INT);
            $stmt->bindParam(':idProducto', $producto['id'], PDO::PARAM_INT);
            $stmt->bindParam(':cantProducto', $producto['cantidad'], PDO::PARAM_INT);
            $idTipoCompra = 1; // Ajusta este valor según sea necesario
            $stmt->bindParam(':idTipoCompra', $idTipoCompra, PDO::PARAM_INT);
            $stmt->bindParam(':idEmpleado', $idEmpleado, PDO::PARAM_INT);
            $stmt->bindParam(':idCliente', $idCliente, PDO::PARAM_INT);
            $stmt->execute();

            // Actualizar la cantidad de productos en la tabla 'producto'
            $sql = "UPDATE producto SET cantProducto = cantProducto - :cantProducto WHERE idProducto = :idProducto";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':cantProducto', $producto['cantidad'], PDO::PARAM_INT);
            $stmt->bindParam(':idProducto', $producto['id'], PDO::PARAM_INT);
            $stmt->execute();
        }

        $conn->commit();
        echo json_encode(array('success' => true, 'message' => 'Venta registrada con éxito.'));
    } catch (PDOException $e) {
        $conn->rollBack();
        echo json_encode(array('success' => false, 'message' => 'Error al registrar la venta: ' . $e->getMessage()));
    } catch (Exception $e) {
        echo json_encode(array('success' => false, 'message' => 'Error: ' . $e->getMessage()));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'Método no permitido.'));
}
?>
