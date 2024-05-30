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

    // Método para filtrar productos por texto de búsqueda
    private static function filterBySearch(&$sql, $searchQuery) {
        if ($searchQuery) {
            $sql .= " AND LOWER(producto) LIKE :searchQuery";
        }
    }

    // Método para filtrar productos por categoría
    private static function filterByCategory(&$sql, $category) {
        if ($category) {
            $sql .= " AND idCategoria = :category";
        }
    }

    // Método para filtrar productos por rango de precio
    private static function filterByPrice(&$sql, $priceRange, $priceParts) {
        if ($priceRange && count($priceParts) == 2) {
            $sql .= " AND valorProducto BETWEEN :priceMin AND :priceMax";
        }
    }

    // Método para ordenar productos
    private static function sortProducts(&$sql, $sortOption) {
        if ($sortOption) {
            if ($sortOption == 'az') {
                $sql .= " ORDER BY producto ASC";
            } elseif ($sortOption == 'za') {
                $sql .= " ORDER BY producto DESC";
            } elseif ($sortOption == 'low-high') {
                $sql .= " ORDER BY valorProducto ASC";
            } elseif ($sortOption == 'high-low') {
                $sql .= " ORDER BY valorProducto DESC";
            }
        }
    }

    // Método para obtener productos filtrados y ordenados
    public static function getFilteredProducts($conn, $searchQuery, $category, $priceRange, $sortOption) {
        $sql = "SELECT * FROM producto WHERE 1=1";

        // Aplicar filtros
        self::filterBySearch($sql, $searchQuery);
        self::filterByCategory($sql, $category);
        self::filterByPrice($sql, $priceRange, explode('-', $priceRange));

        // Aplicar ordenamiento
        self::sortProducts($sql, $sortOption);

        $stmt = $conn->prepare($sql);

        if ($searchQuery) {
            $stmt->bindValue(':searchQuery', '%' . $searchQuery . '%');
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
            $productos[] = $producto;
        }
        return $productos;
    }
    
}
