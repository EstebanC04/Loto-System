<?php
class TipoPersona {
    public $idTipoPersona;
    public $tipoPersona;
    
    public static function getAllTiposPersona($conn) {
        try {
            $sql = "SELECT * FROM tipoPersona";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los tipos de persona: " . $e->getMessage();
            return false;
        }
    }
}
