<?php
class Almacen {
    public $idAlmacen;
    public $almacen;
    public $idDireccion; // Relación con Direccion
    
    // Método para obtener todos los almacenes
    public static function getAllAlmacenes($conn) {
        $almacenes = [];

        try {
            $sql = "SELECT a.idAlmacen, a.almacen, d.direccion 
                    FROM almacen a
                    LEFT JOIN direccion d ON a.idDireccion = d.idDireccion";

            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
                $almacen = new Almacen();
                $almacen->idAlmacen = $row['idAlmacen'];
                $almacen->almacen = $row['almacen'];
                $almacen->direccion = $row['direccion']; // Agregar la dirección en lugar del ID
                $almacenes[] = $almacen;
            }
        } catch (PDOException $e) {
            echo "Error al obtener los almacenes: " . $e->getMessage();
        }

        return $almacenes;
    }

    // Método para insertar un nuevo almacén
    public function insertAlmacen($conn) {
        try {
            $sql = "INSERT INTO almacen (almacen, idDireccion) VALUES (:almacen, :idDireccion)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':almacen', $this->almacen, PDO::PARAM_STR);
            $stmt->bindParam(':idDireccion', $this->idDireccion, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al insertar el almacén: " . $e->getMessage();
            return false;
        }
    }

    // Método para obtener un solo almacén
    public static function getAlmacenById($conn, $idAlmacen) {
        try {
            $sql = "SELECT * FROM almacen WHERE idAlmacen = :idAlmacen";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idAlmacen', $idAlmacen, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener el almacén: " . $e->getMessage();
            return false;
        }
    }

    // Método para actualizar un almacén existente
    public function updateAlmacen($conn) {
        try {
            $sql = "UPDATE almacen SET almacen = :almacen, idDireccion = :idDireccion WHERE idAlmacen = :idAlmacen";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':almacen', $this->almacen, PDO::PARAM_STR);
            $stmt->bindParam(':idDireccion', $this->idDireccion, PDO::PARAM_INT);
            $stmt->bindParam(':idAlmacen', $this->idAlmacen, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el almacén: " . $e->getMessage();
            return false;
        }
    }
}
