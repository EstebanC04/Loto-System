<?php
class TipoDoc {
    public $idTipoDoc;
    public $tipoDoc;
    
    // Método para obtener todos los tipos de documento
    public static function getAllTiposDoc($conn) {
        try {
            $sql = "SELECT * FROM tipoDoc";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los tipos de documento: " . $e->getMessage();
            return false;
        }
    }
}
