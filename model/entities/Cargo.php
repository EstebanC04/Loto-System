<?php
class Cargo {
    public $idCargo;
    public $cargo;

    // Constructor para inicializar los atributos
    public function __construct($idCargo = null, $cargo = null) {
        $this->idCargo = $idCargo;
        $this->cargo = $cargo;
    }

    // Método para obtener la representación en string del objeto Cargo
    public function __toString() {
        return "Cargo[idCargo=$this->idCargo, cargo=$this->cargo]";
    }
}
