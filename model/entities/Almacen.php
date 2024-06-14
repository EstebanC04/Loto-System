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

   
}
