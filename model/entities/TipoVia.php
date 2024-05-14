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
    
     // Método para obtener la abreviación dado un ID de tipo de vía
    public static function getAbreviacionById($conn, $idTipoVia) {
        try {
            $sql = "SELECT abreviacion FROM tipoVia WHERE idTipoVia = :idTipoVia";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idTipoVia', $idTipoVia);
            $stmt->execute();
            $abreviacion = $stmt->fetchColumn();
            return $abreviacion;
        } catch (PDOException $e) {
            echo "Error al obtener la abreviación del tipo de vía: " . $e->getMessage();
            return false;
        }
    }
}

