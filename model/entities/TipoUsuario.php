<?php

class TipoUsuario {
    public $idTipoUsuario;
    public $tipoUsuario;
    
    public static function getAllTiposUsuario($conn) {
        try {
            $sql = "SELECT * FROM tipousuario";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los tipos de usuario: " . $e->getMessage();
        }
    }
}
