<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Usuario.php';
include_once '../../model/entities/Persona.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idPersona = $_POST['idPersona'];
    $primNombre = $_POST['primNombre'];
    $secNombre = $_POST['secNombre'];
    $primApellido = $_POST['primApellido'];
    $secApellido = $_POST['secApellido'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_BCRYPT); // Asegúrate de que este campo coincida con el formulario
    $idRol = $_POST['idRol'];
    $fechaModificacion = date('Y-m-d H:i:s');

    try {
        $persona = new Persona();
        $persona->idPersona = $idPersona;
        $persona->primNombre = $primNombre;
        $persona->secNombre = $secNombre;
        $persona->primApellido = $primApellido;
        $persona->secApellido = $secApellido;
        $persona->celular = $celular;

        Persona::updatePersona($conn, $persona);

        $usuarioObj = new Usuario();
        $usuarioObj->idPersona = $idPersona;
        $usuarioObj->correo = $correo;
        $usuarioObj->usuario = $usuario;
        $usuarioObj->contrasena = $contrasena; // Asegúrate de que este campo coincida con el formulario
        $usuarioObj->fechaModificacion = $fechaModificacion;
        $usuarioObj->idRol = $idRol;

        Usuario::updateUsuario($conn, $usuarioObj);

        echo 'Usuario editado exitosamente';
    } catch (Exception $e) {
        echo 'Error al editar el usuario: ' . $e->getMessage();
    }
}




