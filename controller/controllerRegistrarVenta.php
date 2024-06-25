if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $productos = $_POST['productos'];

        if (!is_array($productos) || empty($productos)) {
            echo json_encode(array('success' => false, 'message' => 'No se han recibido productos válidos.'));
            exit;
        }

        // Verificar que todos los productos existen
        $productoIds = array_column($productos, 'id');
        $productoIdsString = implode(',', array_map('intval', $productoIds)); // Convertir IDs a un string separado por comas

        $sql = "SELECT idProducto FROM producto WHERE idProducto IN ($productoIdsString)";
        $stmt = $conn->query($sql);
        $productosExistentes = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

        if (count($productosExistentes) !== count($productoIds)) {
            echo json_encode(array('success' => false, 'message' => 'Uno o más productos no existen.'));
            exit;
        }

        $conn->beginTransaction();

        $sql = "INSERT INTO compra (idEmpleado, fechaCompra) VALUES ((SELECT idEmpleado FROM empleado WHERE idPersona = :idPersona), NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idPersona', $idPersona, PDO::PARAM_INT);
        $stmt->execute();
        
        $idCompra = $conn->lastInsertId();

        foreach ($productos as $producto) {
            $idProducto = $producto['id'];
            $cantidad = $producto['cantidad'];

            $sql = "INSERT INTO compra (idFactura, idProducto, cantProducto, idTipoCompra) VALUES (:idCompra, :idProducto, :cantProducto, :idTipoCompra)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idCompra', $idCompra, PDO::PARAM_INT);
            $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
            $stmt->bindParam(':cantProducto', $cantidad, PDO::PARAM_INT);
            $idTipoCompra = 1;
            $stmt->bindParam(':idTipoCompra', $idTipoCompra, PDO::PARAM_INT);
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
