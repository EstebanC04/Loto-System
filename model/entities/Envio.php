<?php
class Envio {
    public $idEnvio;
    public $idEstadoEnvio; // Relación con EstadoEnvio
    public $fechaEnvio;
    public $fechaActualizacion;
    public $fechaEntrega;
    public $idDireccion; // Relación con Direccion

    public static function getById($conn, $idEnvio) {
        try {
            $sql = "SELECT * FROM envio WHERE idEnvio = :idEnvio";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idEnvio', $idEnvio);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el envío por ID: " . $e->getMessage();
        }
    }
}
