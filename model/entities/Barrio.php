<?php
class Barrio {
    public $idBarrio;
    public $barrio;
    public $idCiudad;
    
    // Método para obtener todos los barrios
    public static function getAllBarrios($conn) {
        try {
            $sql = "SELECT * FROM barrio";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los barrios: " . $e->getMessage();
            return false;
        }
    }
}
