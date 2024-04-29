<?php

class Producto {
    public $idProducto;
    public $producto;
    public $valorProducto;
    public $imagen;
    public $cantProducto;
    public $idAlmacen; // Relación con Almacen
    public $idCategoria; // Relación con Categoria

    // Método para obtener productos por categoría
    public static function getProductosByCategoria($conn, $idCategoria) {
        $productos = [];

        $sql = "SELECT * FROM producto WHERE idCategoria = :idCategoria";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idCategoria', $idCategoria);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($result as $row) {
            $producto = new Producto();
            $producto->idProducto = $row['idProducto'];
            $producto->producto = $row['producto'];
            $producto->valorProducto = $row['valorProducto'];
            $producto->imagen = $row['imagen'];
            $producto->cantProducto = $row['cantProducto'];
            $producto->idAlmacen = $row['idAlmacen'];
            $producto->idCategoria = $row['idCategoria'];
            $productos[] = $producto;
        }

        return $productos;
    }

}
