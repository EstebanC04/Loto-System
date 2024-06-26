<?php
include_once '../../model/conexion.php';
include_once '../../model/entities/Persona.php';
include_once '../../model/entities/Usuario.php';
include_once '../../model/entities/Empleado.php';
include_once '../../model/entities/Rol.php';
include_once '../../model/entities/Genero.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario modal
    $primNombre = $_POST['primNombre'];
    $secNombre = $_POST['secNombre'];
    $primApellido = $_POST['primApellido'];
    $secApellido = $_POST['secApellido'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_BCRYPT);
    $idRol = $_POST['idRol'];
    $idGenero = $_POST['idGenero'];
    $docPersona = $_POST['docPersona'];
    $idTipoUsuario = 1; // Tipo de usuario por defecto
    $idEstado = 1; // Estado por defecto (activo)
    $fechaCreacion = date('Y-m-d H:i:s');
    $fechaModificacion = date('Y-m-d H:i:s');

    // Verificar si el documento ya está registrado
    if (Persona::isDocumentoRegistrado($conn, $docPersona)) {
        echo 'El documento ya está registrado.';
        exit;
    }

    // Crear objeto Persona y guardarlo en la base de datos
    $persona = new Persona();
    $persona->idTipoDoc = 1; // Tipo de documento por defecto
    $persona->docPersona = $docPersona;
    $persona->idTipoPersona = 1; // Tipo de persona por defecto
    $persona->primNombre = $primNombre;
    $persona->secNombre = $secNombre;
    $persona->primApellido = $primApellido;
    $persona->secApellido = $secApellido;
    $persona->celular = $celular;
    $persona->idGenero = $idGenero; // Género seleccionado

    // Iniciar transacción para asegurar la integridad de los datos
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

        // Insertar en la tabla empleado (opcional, depende de tu aplicación)
        $idCargo = $idRol; // Suponiendo que el idCargo es igual al idRol
        $empleado = new Empleado(null, $idPersona, $idCargo);
        Empleado::insert($conn, $empleado);

        // Confirmar transacción
        $conn->commit();
        echo 'Usuario registrado exitosamente';
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $conn->rollBack();
        echo 'Error al registrar el usuario: ' . $e->getMessage();
    }
}






