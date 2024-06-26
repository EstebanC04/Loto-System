<?php
class Compra {
    public $idCompra;
    public $idFactura; // Relación con Factura
    public $idProducto; // Relación con Producto
    public $cantProducto;
    public $idTipoCompra; // Relación con TipoCompra
    public $fechaCompra; // Fecha de la compra

    // Constructor para asignar valores a las propiedades
    public function __construct($idCompra, $idFactura, $idProducto, $cantProducto, $idTipoCompra, $fechaCompra) {
        $this->idCompra = $idCompra;
        $this->idFactura = $idFactura;
        $this->idProducto = $idProducto;
        $this->cantProducto = $cantProducto;
        $this->idTipoCompra = $idTipoCompra;
        $this->fechaCompra = $fechaCompra;
    }

    public static function getByFacturaId($conn, $idFactura) {
        try {
            $sql = "SELECT * FROM compra WHERE idFactura = :idFactura";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idFactura', $idFactura, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Error al obtener las compras por ID de factura: " . $e->getMessage());
        }
    }
}
?>
