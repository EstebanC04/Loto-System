<?php
class TipoCompra {
    public $idTipoCompra;
    public $tipoCompra;
    public $abreviacion;

    // Constructor
    public function __construct($idTipoCompra, $tipoCompra, $abreviacion) {
        $this->idTipoCompra = $idTipoCompra;
        $this->tipoCompra = $tipoCompra;
        $this->abreviacion = $abreviacion;
    }

    // Obtener todos los tipos de compra
    public static function getAll($conn) {
        try {
            $sql = "SELECT * FROM tipoCompra";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener los tipos de compra: " . $e->getMessage();
        }
    }

    // Obtener un tipo de compra por ID
    public static function getById($conn, $idTipoCompra) {
        try {
            $sql = "SELECT * FROM tipoCompra WHERE idTipoCompra = :idTipoCompra";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idTipoCompra', $idTipoCompra);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error al obtener el tipo de compra por ID: " . $e->getMessage();
        }
    }
}
?>
