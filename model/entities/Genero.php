<?php
class Genero {
    public $idGenero;
    public $genero;
    public $abreviacion;
    
    // Método para obtener todos los géneros
    public static function getAllGeneros($conn) {
        try {
            $sql = "SELECT * FROM genero";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los géneros: " . $e->getMessage();
            return false;
        }
    }
}
