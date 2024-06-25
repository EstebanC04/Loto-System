<?php
class Factura {
    public $idFactura;
    public $totalProductos;
    public $totalFactura;
    public $fechaFactura;
    public $idEnvio; // Relación con Envio

    // Constructor para asignar valores a las propiedades
    public function __construct($idFactura, $totalProductos, $totalFactura, $fechaFactura, $idEnvio) {
        $this->idFactura = $idFactura;
        $this->totalProductos = $totalProductos;
        $this->totalFactura = $totalFactura;
        $this->fechaFactura = $fechaFactura;
        $this->idEnvio = $idEnvio;
    }

    public static function getById($conn, $idFactura) {
        try {
            $sql = "SELECT * FROM factura WHERE idFactura = :idFactura";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idFactura', $idFactura, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener la factura por ID: " . $e->getMessage());
        }
    }

    public static function getFacturaCompleta($conn, $idFactura) {
        try {
            $sql = "SELECT f.*, e.fechaEnvio, e.fechaEntrega, ee.estadoEnvio, p.primNombre, p.secNombre, p.primApellido, p.secApellido,
                           p.idTipoDoc, p.docPersona, p.celular, u.correo, d.numViaPcpal, d.idTipoViaPcpal, d.numViaSec, d.idTipoViaSec, d.numCasa
                    FROM factura f
                    INNER JOIN envio e ON f.idEnvio = e.idEnvio
                    INNER JOIN estado_envio ee ON e.idEstadoEnvio = ee.idEstadoEnvio
                    INNER JOIN direccion d ON e.idDireccion = d.idDireccion
                    INNER JOIN persona p ON d.idPersona = p.idPersona
                    INNER JOIN usuario u ON p.idPersona = u.idPersona
                    WHERE f.idFactura = :idFactura";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idFactura', $idFactura, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Obtener las compras asociadas a la factura
            $compras = Compra::getByFacturaId($conn, $idFactura);
            $result['compras'] = $compras;
            
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener la factura completa por ID: " . $e->getMessage());
        }
    }
}
?>
