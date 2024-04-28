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

        try {
            // Consulta SQL para obtener productos por categoría
            $sql = "SELECT * FROM producto WHERE idCategoria = :idCategoria";
            
            // Preparar la consulta
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idCategoria', $idCategoria);
            
            // Ejecutar la consulta
            $stmt->execute();
            
            // Obtener resultados como un array asociativo
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Recorrer los resultados y crear objetos Producto
            foreach ($result as $row) {
                $producto = new Producto();
                $producto->idProducto = $row['idProducto'];
                $producto->producto = $row['producto'];
                $producto->valorProducto = $row['valorProducto'];
                $producto->imagen = $row['imagen'];
                $producto->cantProducto = $row['cantProducto'];
                $producto->idAlmacen = $row['idAlmacen'];
                $producto->idCategoria = $row['idCategoria'];
                
                // Agregar el producto al arreglo
                $productos[] = $producto;
            }
        } catch (PDOException $e) {
            // Manejo de errores
            echo "Error al obtener los productos: " . $e->getMessage();
        }

        // Devolver el arreglo de productos
        return $productos;
    }
}
