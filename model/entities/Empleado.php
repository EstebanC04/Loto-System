<?php
class Empleado {
    public $idEmpleado;
    public $idPersona; // Relación con Persona
    public $idCargo; // Relación con Cargo

    // Constructor
    public function __construct($idEmpleado, $idPersona, $idCargo) {
        $this->idEmpleado = $idEmpleado;
        $this->idPersona = $idPersona;
        $this->idCargo = $idCargo;
    }

    // Insertar un nuevo empleado
    public static function insert($conn, $empleado) {
        try {
            $sql = "INSERT INTO empleado (idPersona, idCargo) VALUES (:idPersona, :idCargo)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $empleado->idPersona);
            $stmt->bindParam(':idCargo', $empleado->idCargo);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al insertar el empleado: " . $e->getMessage();
            return false;
        }
    }

    // Obtener un empleado por ID
    public static function getById($conn, $idEmpleado) {
        try {
            $sql = "SELECT * FROM empleado WHERE idEmpleado = :idEmpleado";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idEmpleado', $idEmpleado);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el empleado por ID: " . $e->getMessage();
        }
    }
}
?>