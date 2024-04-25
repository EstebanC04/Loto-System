<?php
class Direccion {
    public $idDireccion;
    public $idPersona; // Relación con Persona
    public $idTipoViaPcpal; // Relación con TipoVia
    public $numViaPcpal;
    public $idTipoViaSec; // Relación con TipoVia
    public $numViaSec;
    public $numCasa;
    public $idComplemento; // Relación con Complemento
    public $idBarrio; // Relación con Barrio
}
