<?php
class Ciudad {
    public $idCiudad;
    public $ciudad;
    
    // Método para obtener todas las ciudades
    public static function getAllCiudades($conn) {
        try {
            $sql = "SELECT * FROM ciudad";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener las ciudades: " . $e->getMessage();
            return false;
        }
    }
}
