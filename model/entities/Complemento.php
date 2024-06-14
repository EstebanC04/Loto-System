<?php
class Complemento {
    public $idComplemento;
    public $complemento;
    
    // Método para obtener todos los complementos
    public static function getAllComplementos($conn) {
        try {
            $sql = "SELECT * FROM complemento";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los complementos: " . $e->getMessage();
            return false;
        }
    }
}
