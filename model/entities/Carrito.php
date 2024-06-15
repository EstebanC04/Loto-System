<?php
class Carrito {
    private $conn;
    private $table_name = "carrito";

    public $idCliente;
    public $idProducto;
    public $cantidad;

    // Constructor para inicializar la conexión a la base de datos
    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para agregar un producto al carrito
    public function agregarProducto() {
        $query = "INSERT INTO " . $this->table_name . " (idCliente, idProducto, cantidad)
                  VALUES (:idCliente, :idProducto, :cantidad)
                  ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":idCliente", $this->idCliente);
        $stmt->bindParam(":idProducto", $this->idProducto);
        $stmt->bindParam(":cantidad", $this->cantidad);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Método para eliminar un producto del carrito
    public function eliminarProducto() {
        $query = "DELETE FROM " . $this->table_name . " WHERE idCliente = :idCliente AND idProducto = :idProducto";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":idCliente", $this->idCliente);
        $stmt->bindParam(":idProducto", $this->idProducto);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Método para actualizar la cantidad de un producto en el carrito
    public function actualizarCantidad() {
        $query = "UPDATE " . $this->table_name . " SET cantidad = :cantidad WHERE idCliente = :idCliente AND idProducto = :idProducto";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":idCliente", $this->idCliente);
        $stmt->bindParam(":idProducto", $this->idProducto);
        $stmt->bindParam(":cantidad", $this->cantidad);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Método para obtener los productos en el carrito de un cliente
    public function obtenerCarrito() {
        $query = "SELECT p.*, c.cantidad
                  FROM " . $this->table_name . " c
                  LEFT JOIN productos p ON c.idProducto = p.id
                  WHERE c.idCliente = :idCliente";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":idCliente", $this->idCliente);

        $stmt->execute();

        return $stmt;
    }
}
