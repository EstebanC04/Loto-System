<?php
class TipoVia {
    public $idTipoVia;
    public $tipoVia;
    public $abreviacion;
    
    public static function getAllTiposVia($conn) {
        try {
            $sql = "SELECT * FROM tipoVia";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los tipos de vía: " . $e->getMessage();
            return false;
        }
    }
}
