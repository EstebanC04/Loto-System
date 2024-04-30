<?php
class Persona {
    public $idPersona;
    public $docPersona; // Cambiado de 'identificacion' a 'docPersona'
    public $primNombre;
    public $secNombre;
    public $primApellido;
    public $secApellido;
    public $celular;
    public $idGenero;

    public static function getByIdentificacion($conn, $docPersona) {
        try {
            $sql = "SELECT * FROM persona WHERE docPersona = :docPersona"; // Cambiado de 'identificacion' a 'docPersona'
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':docPersona', $docPersona); // Cambiado de ':identificacion' a ':docPersona'
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener la persona por identificación: " . $e->getMessage();
        }
    }
}
