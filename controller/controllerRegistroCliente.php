<?php
// incluir la conexión.php
include_once '../model/conexion.php';
// Incluir las clases necesarias
require_once '../model/entities/Persona.php';
require_once '../model/entities/Usuario.php';
require_once '../model/entities/Direccion.php';
require_once '../model/entities/Cliente.php';


// Verificar si se recibieron datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los datos del formulario
    $tipoDoc = $_POST['tipoDoc'];
    $numeroDocumento = $_POST['numeroDocumento'];
    $nombreCompleto = $_POST['nombre'];
    $apellidoCompleto = $_POST['apellido'];
    $genero = $_POST['genero'];
    $tipoPersona = $_POST['tipoPersona'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $tipoVia = $_POST['tipoVia'];
    $numeroViaPrincipal = $_POST['numeroViaPrincipal'];
    $tipoViaSecundaria = $_POST['tipoViaSecundaria'];
    $numeroViaSecundaria = $_POST['numeroViaSecundaria'];
    $numeroCasa = $_POST['numeroCasa'];
    $complemento = $_POST['complemento'];
    $ciudad = $_POST['ciudad'];
    $barrio = $_POST['barrio'];
    $usuarioRegistro = $_POST['usuario'];
    $password = $_POST['password'];

    // Validar que el correo electrónico no esté registrado
    $correoRegistrado = Usuario::isCorreoRegistrado($conn, $email);
    if ($correoRegistrado) {
        echo "El correo electrónico ya está registrado.";
        exit();
    }

    // Validar que el número de documento no esté registrado
    $documentoRegistrado = Persona::isDocumentoRegistrado($conn, $numeroDocumento);
    if ($documentoRegistrado) {
        echo "El número de documento ya está registrado.";
        exit();
    }

    // Validar que el número de celular no esté registrado
    $celularRegistrado = Persona::isCelularRegistrado($conn, $celular);
    if ($celularRegistrado) {
        echo "El número de celular ya está registrado.";
        exit();
    }

    // Dividir el nombre completo en nombre y apellido
    $nombres = explode(' ', $nombreCompleto);
    $primerNombre = $nombres[0];
    $segundoNombre = count($nombres) > 1 ? end($nombres) : '';

    // Dividir el apellido completo en apellido y segundo apellido
    $apellidos = explode(' ', $apellidoCompleto);
    $primerApellido = $apellidos[0];
    $segundoApellido = count($apellidos) > 1 ? end($apellidos) : '';

    // Crear una instancia de Persona
    $persona = new Persona();
    $persona->idTipoDoc = $tipoDoc;
    $persona->docPersona = $numeroDocumento;
    $persona->idTipoPersona  = $tipoPersona;
    $persona->primNombre = $primerNombre;
    $persona->secNombre = $segundoNombre;
    $persona->primApellido = $primerApellido;
    $persona->secApellido = $segundoApellido;
    $persona->celular = $celular;
    $persona->idGenero = $genero;

    // Insertar la persona en la base de datos
    $personaInsertada = Persona::insertPersona($conn, $persona);
    if (!$personaInsertada) {
        echo "Error al insertar la persona.";
        exit();
    }

    // Obtener el ID de la persona recién insertada
    $idPersona = $conn->lastInsertId();
    
    $fechaActual = date('Y-m-d H:i:s');
    
    // Crear una instancia de Usuario
    $usuario = new Usuario();
    $usuario->idPersona = $idPersona;
    $usuario->correo = $email;
    $usuario->usuario = $usuarioRegistro;
    $usuario->contrasena = password_hash($password, PASSWORD_DEFAULT);
    $usuario->fechaCreacion = $fechaActual;
    $usuario->fechaModificacion = $fechaActual; 
    $usuario->idRol = 4; // rol por defecto de cliente es 4
    $usuario->idEstado = 1; // Suponiendo que el estado por defecto es 1
    $usuario->idTipoUsuario = 2; // tipo de usuario de cliente por defecto es 2

    // Insertar el usuario en la base de datos
    $usuarioInsertado = Usuario::insertUsuario($conn, $usuario);
    if (!$usuarioInsertado) {
        echo "Error al insertar el usuario.";
        exit();
    }
    
    // Crear una instancia de Dirección
    $direccion = new Direccion();
    $direccion->idPersona = $idPersona;
    $direccion->idTipoViaPcpal = $tipoVia;
    $direccion->numViaPcpal = $numeroViaPrincipal;
    $direccion->idTipoViaSec = $tipoViaSecundaria;
    $direccion->numViaSec = $numeroViaSecundaria;
    $direccion->numCasa = $numeroCasa;
    $direccion->idComplemento = $complemento;
    $direccion->idBarrio = $barrio;

    // Insertar la dirección en la base de datos
    $direccionInsertada = Direccion::insertDireccion($conn, $direccion);
    if (!$direccionInsertada) {
        echo "Error al insertar la dirección.";
        exit();
    }
    // Insertar el cliente en la base de datos
    $cliente = new Cliente();
    $cliente->idPersona = $idPersona;
    $clienteInsertado = Cliente::insertCliente($conn, $cliente);
    if (!$clienteInsertado) {
        echo "Error al insertar el cliente.";
        exit();
    }


    // Todo se insertó correctamente
    echo "¡Registro exitoso!";
}
