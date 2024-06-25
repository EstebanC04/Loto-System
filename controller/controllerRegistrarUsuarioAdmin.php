<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Persona.php';
include_once '../../model/entities/Usuario.php';
include_once '../../model/entities/Empleado.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario
    $primNombre = $_POST['primNombre'];
    $secNombre = $_POST['secNombre'];
    $primApellido = $_POST['primApellido'];
    $secApellido = $_POST['secApellido'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_BCRYPT);
    $idRol = $_POST['idRol'];
    $idTipoUsuario = 1; // Tipo de usuario por defecto
    $idEstado = 1; // Estado por defecto (activo)
    $fechaCreacion = date('Y-m-d H:i:s');
    $fechaModificacion = date('Y-m-d H:i:s');

    // Crear objeto Persona y guardarlo en la base de datos
    $persona = new Persona();
    $persona->idTipoDoc = 1; // Asumiendo un tipo de documento por defecto
    $persona->docPersona = $_POST['docPersona'];
    $persona->idTipoPersona = 1; // Asumiendo un tipo de persona por defecto
    $persona->primNombre = $primNombre;
    $persona->secNombre = $secNombre;
    $persona->primApellido = $primApellido;
    $persona->secApellido = $secApellido;
    $persona->celular = $celular;
    $persona->idGenero = 1; // Asumiendo un género por defecto

    $conn->beginTransaction();
    try {
        Persona::insertPersona($conn, $persona);
        $idPersona = $conn->lastInsertId();

        // Crear objeto Usuario y guardarlo en la base de datos
        $usuarioObj = new Usuario();
        $usuarioObj->idPersona = $idPersona;
        $usuarioObj->correo = $correo;
        $usuarioObj->usuario = $usuario;
        $usuarioObj->contrasena = $contrasena;
        $usuarioObj->fechaCreacion = $fechaCreacion;
        $usuarioObj->fechaModificacion = $fechaModificacion;
        $usuarioObj->idRol = $idRol;
        $usuarioObj->idEstado = $idEstado;
        $usuarioObj->idTipoUsuario = $idTipoUsuario;

        Usuario::insertUsuario($conn, $usuarioObj);

        // Insertar en la tabla empleado
        $idCargo = $idRol; // Suponiendo que el idCargo es igual al idRol
        $empleado = new Empleado(null, $idPersona, $idCargo);
        Empleado::insert($conn, $empleado);

        $conn->commit();
        echo 'Usuario registrado exitosamente';
    } catch (Exception $e) {
        $conn->rollBack();
        echo 'Error al registrar el usuario: ' . $e->getMessage();
    }
}
