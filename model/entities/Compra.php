<?php
class Compra {
    public $idCompra;
    public $fechaCompra;
    public $idProducto; // Relación con Producto
    public $cantProducto;
    public $idTipoCompra; // Relación con TipoCompra
    public $idCliente; // Relación con Cliente
    public $idEmpleado; // Relación con Empleado
    public $idFactura; // Relación con Factura
}
