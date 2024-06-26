<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Usuario.php';
include_once '../../model/entities/Persona.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $idPersona = $_GET['idPersona'];
<<<<<<< HEAD

    try {
        // Obtener información de la persona
        $persona = Persona::getById($conn, $idPersona);
        // Obtener información del usuario
        $usuario = Usuario::getByIdPersona($conn, $idPersona);

        if ($persona && $usuario) {
            // Combinar los datos de persona y usuario
            $response = array_merge($persona, $usuario);
            echo json_encode($response);
        } else {
            echo json_encode(['error' => 'Usuario no encontrado']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error al obtener los datos del usuario: ' . $e->getMessage()]);
    }
=======
    $usuario = Usuario::getUsuarioById($conn, $idPersona); // Ajusta el método según tu implementación
    echo json_encode($usuario);
>>>>>>> Edwin
}
