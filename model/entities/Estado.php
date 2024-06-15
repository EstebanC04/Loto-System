<?php
class Estado {
    public $idEstado;
    public $estado;

    public function __construct($idEstado = null, $estado = null) {
        $this->idEstado = $idEstado;
        $this->estado = $estado;
    }

    public static function getAllEstados($conn) {
        try {
            $sql = "SELECT * FROM estado";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener los estados: " . $e->getMessage();
            return false;
        }
    }
}
