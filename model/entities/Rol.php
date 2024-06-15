<?php
class Rol {
    public $idRol;
    public $rol;
    public $idTipoUsuario; // Relación con TipoUsuario
    
    // Método para obtener un rol por su ID
    public static function getRolById($conn, $idRol) {
        try {
            $sql = "SELECT * FROM rol WHERE idRol = :idRol";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idRol', $idRol);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el rol: " . $e->getMessage();
        }
    }
}
