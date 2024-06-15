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
        $sql = "SELECT * FROM producto WHERE idCategoria = :idCategoria";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idCategoria', $idCategoria);
        $stmt->execute();
        return self::fetchProductos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // Método para obtener un solo producto
    public static function getProducto($conn, $idProducto) {
        $sql = "SELECT p.*, a.almacen AS nombreAlmacen, c.categoria AS nombreCategoria 
                FROM producto p
                LEFT JOIN almacen a ON p.idAlmacen = a.idAlmacen 
                LEFT JOIN categoria c ON p.idCategoria = c.idCategoria
                WHERE p.idProducto = :idProducto";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idProducto', $idProducto);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Método para obtener productos filtrados y ordenados
    public static function getFilteredProducts($conn, $searchQuery, $category, $priceRange, $sortOption) {
        $sql = "SELECT p.*, a.almacen, c.categoria 
                FROM producto p 
                LEFT JOIN almacen a ON p.idAlmacen = a.idAlmacen 
                LEFT JOIN categoria c ON p.idCategoria = c.idCategoria 
                WHERE 1=1";

        // Aplicar filtros
        if ($searchQuery) {
            $sql .= " AND LOWER(p.producto) LIKE :searchQuery";
        }

        if ($category) {
            $sql .= " AND p.idCategoria = :category";
        }

        if ($priceRange && count(explode('-', $priceRange)) == 2) {
            $sql .= " AND p.valorProducto BETWEEN :priceMin AND :priceMax";
        }

        // Aplicar ordenamiento
        if ($sortOption) {
            if ($sortOption == 'az') {
                $sql .= " ORDER BY p.producto ASC";
            } elseif ($sortOption == 'za') {
                $sql .= " ORDER BY p.producto DESC";
            } elseif ($sortOption == 'low-high') {
                $sql .= " ORDER BY p.valorProducto ASC";
            } elseif ($sortOption == 'high-low') {
                $sql .= " ORDER BY p.valorProducto DESC";
            }
        }

        $stmt = $conn->prepare($sql);

        if ($searchQuery) {
            $stmt->bindValue(':searchQuery', '%' . strtolower($searchQuery) . '%');
        }

        if ($category) {
            $stmt->bindValue(':category', $category);
        }

        if ($priceRange) {
            $priceParts = explode('-', $priceRange);
            $stmt->bindValue(':priceMin', $priceParts[0]);
            $stmt->bindValue(':priceMax', $priceParts[1]);
        }

        $stmt->execute();
        return self::fetchProductos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // Método para actualizar un producto
    public function updateProducto($conn) {
        $sql = "UPDATE producto 
                SET producto = :producto, valorProducto = :valorProducto, imagen = :imagen, 
                    cantProducto = :cantProducto, idAlmacen = :idAlmacen, idCategoria = :idCategoria 
                WHERE idProducto = :idProducto";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':producto', $this->producto);
        $stmt->bindParam(':valorProducto', $this->valorProducto);
        $stmt->bindParam(':imagen', $this->imagen);
        $stmt->bindParam(':cantProducto', $this->cantProducto);
        $stmt->bindParam(':idAlmacen', $this->idAlmacen);
        $stmt->bindParam(':idCategoria', $this->idCategoria);
        $stmt->bindParam(':idProducto', $this->idProducto);
        return $stmt->execute();
    }

    // Método para convertir resultados de consulta en objetos Producto
    private static function fetchProductos($result) {
        $productos = [];
        foreach ($result as $row) {
            $producto = new Producto();
            $producto->idProducto = $row['idProducto'];
            $producto->producto = $row['producto'];
            $producto->valorProducto = $row['valorProducto'];
            $producto->imagen = $row['imagen'];
            $producto->cantProducto = $row['cantProducto'];
            $producto->idAlmacen = $row['idAlmacen'];
            $producto->idCategoria = $row['idCategoria'];
            $producto->nombreAlmacen = $row['almacen'] ?? null;
            $producto->nombreCategoria = $row['categoria'] ?? null;
            $productos[] = $producto;
        }
        return $productos;
    }
    public function insert($conn) {
        $sql = "INSERT INTO producto (producto, valorProducto, imagen, cantProducto, idAlmacen, idCategoria) 
                VALUES (:producto, :valorProducto, :imagen, :cantProducto, :idAlmacen, :idCategoria)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':producto', $this->producto);
        $stmt->bindParam(':valorProducto', $this->valorProducto);
        $stmt->bindParam(':imagen', $this->imagen);
        $stmt->bindParam(':cantProducto', $this->cantProducto);
        $stmt->bindParam(':idAlmacen', $this->idAlmacen);
        $stmt->bindParam(':idCategoria', $this->idCategoria);
        return $stmt->execute();
    }


}
