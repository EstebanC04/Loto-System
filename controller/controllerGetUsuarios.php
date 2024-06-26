<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $idPersona = $_GET['idPersona'];
    $usuario = Usuario::getUsuarioById($conn, $idPersona); // Ajusta el método según tu implementación
    echo json_encode($usuario);
}



