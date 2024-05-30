<?php
class EstadoEnvio {
    public $idEstadoEnvio;
    public $estadoEnvio;

    public static function getById($conn, $idEstadoEnvio) {
        try {
            $sql = "SELECT * FROM estado_envio WHERE idEstadoEnvio = :idEstadoEnvio";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idEstadoEnvio', $idEstadoEnvio);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el estado de envío por ID: " . $e->getMessage();
        }
    }
}
?>
