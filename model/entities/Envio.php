<?php
class Envio {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function getAllEnvios() {
        $sql = "SELECT e.*, CONCAT(d.numViaPcpal, ' ', tvp.abreviacion, ' # ', d.numViaSec, ' ', tvs.abreviacion, '-', d.numCasa) AS direccionCompleta, ee.estadoEnvio
                FROM envios e
                INNER JOIN direccion d ON e.idDireccion = d.idDireccion
                INNER JOIN tipoVia tvp ON d.idTipoViaPcpal = tvp.idTipoVia
                INNER JOIN tipoVia tvs ON d.idTipoViaSec = tvs.idTipoVia
                INNER JOIN estado_envio ee ON e.idEstadoEnvio = ee.idEstadoEnvio";
        $result = $this->conn->query($sql);

        $envios = [];
        while($row = $result->fetch_assoc()) {
            $envios[] = $row;
        }
        return $envios;
    }

    public function getEnvioById($idEnvio) {
        $sql = "SELECT e.*, CONCAT(d.numViaPcpal, ' ', tvp.abreviacion, ' # ', d.numViaSec, ' ', tvs.abreviacion, '-', d.numCasa) AS direccionCompleta, ee.estadoEnvio
                FROM envios e
                INNER JOIN direccion d ON e.idDireccion = d.idDireccion
                INNER JOIN tipoVia tvp ON d.idTipoViaPcpal = tvp.idTipoVia
                INNER JOIN tipoVia tvs ON d.idTipoViaSec = tvs.idTipoVia
                INNER JOIN estado_envio ee ON e.idEstadoEnvio = ee.idEstadoEnvio
                WHERE e.idEnvio = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idEnvio);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateEnvio($idEnvio, $idEstadoEnvio) {
        $sql = "UPDATE envios SET idEstadoEnvio = ? WHERE idEnvio = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $idEstadoEnvio, $idEnvio);
        return $stmt->execute();
    }

    public function getEstados() {
        $sql = "SELECT * FROM estado_envio";
        $result = $this->conn->query($sql);

        $estados = [];
        while($row = $result->fetch_assoc()) {
            $estados[] = $row;
        }
        return $estados;
    }
}
