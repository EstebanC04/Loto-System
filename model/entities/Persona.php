<?php
class Persona {
    public $idPersona;
    public $identificacion;
    public $nombre;
    public $apellido;
    // Otros atributos de la persona

    public static function getByIdentificacion($conn, $identificacion) {
        try {
            $sql = "SELECT * FROM persona WHERE identificacion = :identificacion";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':identificacion', $identificacion);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener la persona por identificación: " . $e->getMessage();
        }
    }
}
