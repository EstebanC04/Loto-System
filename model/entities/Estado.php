<?php

class Estado {
    public $idEstado;
    public $estado;

    // Método constructor
    public function __construct($idEstado, $estado) {
        $this->idEstado = $idEstado;
        $this->estado = $estado;
    }
}
