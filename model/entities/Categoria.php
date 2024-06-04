<?php

class Categoria {
    public $idCategoria;
    public $categoria;
    public $imagen;
    public $idEstado; // Relación con Estado
    
  
    // Método para obtener todas las categorías
    public static function getAllCategorias($conn) {
        $categorias = [];

        try {
            $sql = "SELECT c.idCategoria, c.categoria, c.imagen, e.estado 
                    FROM categoria c
                    LEFT JOIN estado e ON c.idEstado = e.idEstado";

            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
                $categoria = new Categoria();
                $categoria->idCategoria = $row['idCategoria'];
                $categoria->categoria = $row['categoria'];
                $categoria->imagen = $row['imagen'];
                $categoria->estado = $row['estado']; // Agregar el estado en lugar del ID
                $categorias[] = $categoria;
            }
        } catch (PDOException $e) {
            echo "Error al obtener las categorías: " . $e->getMessage();
        }

        return $categorias;
    }
    
     // Método para insertar una nueva categoría
      public function insertCategoria($conn) {
        try {
            // Guardar la imagen en la ruta adecuada
            $rutaImagen = '/loto/assets/images/categorias/' . $this->categoria . '.' . pathinfo($this->imagen['name'], PATHINFO_EXTENSION);
            move_uploaded_file($this->imagen['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $rutaImagen);

            $sql = "INSERT INTO categoria (categoria, imagen, idEstado) VALUES (:categoria, :imagen, :idEstado)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':categoria', $this->categoria, PDO::PARAM_STR);
            $stmt->bindParam(':imagen', $rutaImagen, PDO::PARAM_STR);
            $stmt->bindParam(':idEstado', $this->idEstado, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al insertar la categoría: " . $e->getMessage();
            return false;
        }
    }
        public static function getCategoriaById($conn, $idCategoria) {
        try {
            $sql = "SELECT * FROM categoria WHERE idCategoria = :idCategoria";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idCategoria', $idCategoria, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener la categoría: " . $e->getMessage();
            return false;
        }
    }


    // Método para actualizar una categoría existente
    public function updateCategoria($conn) {
        try {
            $sql = "UPDATE categoria SET categoria = :categoria, imagen = :imagen, idEstado = :idEstado WHERE idCategoria = :idCategoria";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':categoria', $this->categoria, PDO::PARAM_STR);
            $stmt->bindParam(':imagen', $this->imagen, PDO::PARAM_STR);
            $stmt->bindParam(':idEstado', $this->idEstado, PDO::PARAM_INT);
            $stmt->bindParam(':idCategoria', $this->idCategoria, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar la categoría: " . $e->getMessage();
            return false;
        }
    }
    
}
