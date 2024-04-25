<?php
// En la clase Categoria
require_once  '/loto/model/conexion.php';

class Categoria {
    public $idCategoria;
    public $categoria;
    public $imagen;
    public $idEstado; // Relación con Estado
    

    // Método para obtener todas las categorías
    public static function getAllCategorias($conn) {
        // Arreglo para almacenar las categorías
        $categorias = [];

        // Establecer la conexión a la base de datos
        require_once '/loto/model/connexion.php'; // Ajusta la ruta según tu estructura de archivos

        try {
            // Consulta SQL para obtener todas las categorías
            $sql = "SELECT * FROM categoria";
            
            // Preparar la consulta
            $stmt = $conn->prepare($sql);
            
            // Ejecutar la consulta
            $stmt->execute();
            
            // Obtener resultados como un array asociativo
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Recorrer los resultados y crear objetos Categoria
            foreach ($result as $row) {
                $categoria = new Categoria();
                $categoria->idCategoria = $row['idCategoria'];
                $categoria->categoria = $row['categoria'];
                $categoria->imagen = $row['imagen'];
                $categoria->idEstado = $row['idEstado'];
                
                // Agregar la categoría al arreglo
                $categorias[] = $categoria;
            }
        } catch (PDOException $e) {
            // Manejo de errores
            echo "Error al obtener las categorías: " . $e->getMessage();
        }

        // Devolver el arreglo de categorías
        return $categorias;
    }
}
