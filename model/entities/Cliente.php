<?php
class Cliente {
    public $idCliente;
    public $idPersona; // Relación con Persona
    
    // Método para insertar un nuevo cliente
    public static function insertCliente($conn, $cliente) {
        try {
            $sql = "INSERT INTO cliente (idPersona) VALUES (:idPersona)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idPersona', $cliente->idPersona);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo "Error al insertar el cliente: " . $e->getMessage();
            return false;
        }
    }
}
