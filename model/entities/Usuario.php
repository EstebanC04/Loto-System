<?php
class Usuario {
    public $idUsuario;
    public $idPersona; // Relación con Persona
    public $correo;
    public $usuario;
    public $contrasena;
    public $fechaCreacion;
    public $fechaModificacion;
    public $idRol; // Relación con Rol
    public $idEstado; // Relación con Estado
    public $idTipoUsuario; // Relación con TipoUsuario
}
