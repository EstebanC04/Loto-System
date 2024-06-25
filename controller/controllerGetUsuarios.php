<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $idPersona = $_GET['idPersona'];
    $usuario = Usuario::getByIdPersona($conn, $idPersona);
    echo json_encode($usuario);
}
