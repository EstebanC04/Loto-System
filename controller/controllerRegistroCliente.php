<?php
// incluir la conexión.php
include_once '../model/conexion.php';
// Incluir las clases necesarias
require_once '../model/entities/Persona.php';
require_once '../model/entities/Usuario.php';
require_once '../model/entities/Direccion.php';
require_once '../model/entities/Cliente.php';

// Función para validar la contraseña
    function isValidPassword($password) {
        // Expresión regular para validar la contraseña
        $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,14}$/';
        return preg_match($regex, $password);
    }

// Función para limpiar los espacios en blanco al principio y al final de una cadena
    function trimInputs($inputs) {
        foreach ($inputs as $key => $value) {
            if (is_string($value)) {
                $inputs[$key] = trim($value); // Utiliza la función trim() para eliminar espacios en blanco al principio y al final
            }
        }
        return $inputs;
    }    
    
// Verificar si se recibieron datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los datos del formulario
    $inputs = $_POST;
    // Limpiar los espacios en blanco de los campos de texto
    $inputs = trimInputs($inputs);

    // Recibir los datos del formulario limpios
    $tipoDoc = $inputs['tipoDoc'];
    $numeroDocumento = $inputs['numeroDocumento'];
    $nombreCompleto = $inputs['nombre'];
    $apellidoCompleto = $inputs['apellido'];
    $genero = $inputs['genero'];
    $tipoPersona = $inputs['tipoPersona'];
    $email = $inputs['email'];
    $celular = $inputs['celular'];
    $tipoVia = $inputs['tipoVia'];
    $numeroViaPrincipal = $inputs['numeroViaPrincipal'];
    $tipoViaSecundaria = $inputs['tipoViaSecundaria'];
    $numeroViaSecundaria = $inputs['numeroViaSecundaria'];
    $numeroCasa = $inputs['numeroCasa'];
    $complemento = $inputs['complemento'];
    $ciudad = $inputs['ciudad'];
    $barrio = $inputs['barrio'];
    $usuarioRegistro = $inputs['usuario'];
    $password = $inputs['password'];

    // Validar que el número de documento no esté registrado
    $documentoRegistrado = Persona::isDocumentoRegistrado($conn, $numeroDocumento);
    if ($documentoRegistrado) {
        echo "El número de documento ya está registrado.";
        exit();
    }

    // Validar que el correo electrónico no esté registrado
    $correoRegistrado = Usuario::isCorreoRegistrado($conn, $email);
    if ($correoRegistrado) {
        echo "El correo electrónico ya está registrado.";
        exit();
    }

    
    // Validar que el número de celular no esté registrado
    $celularRegistrado = Persona::isCelularRegistrado($conn, $celular);
    if ($celularRegistrado) {
        echo "El número de celular ya está registrado.";
        exit();
    }
    
    // Verificar que el usuario no esté registrado
    $usuarioRegistrado = Usuario::isUsuarioRegistrado($conn, $usuarioRegistro);
    if ($usuarioRegistrado) {
        echo "El usuario ya está registrado.";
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
    
    // Validar la contraseña
    $contrasena = $_POST['password'];
    if (!isValidPassword($contrasena)) {
        echo "La contraseña debe tener entre 8 y 14 caracteres, al menos una mayúscula, un número y un carácter especial.";
        exit();
    }

    
    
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
    
    function enviarCorreoRegistro($email, $primerNombre, $segundoNombre, $primerApellido, $segundoApellido, $usuarioRegistro)
    {
        require '/loto/controller/enviarCorreo.php'; 

        // Configurar el correo electrónico
        $mensaje = 'Hola ' . $primerNombre . ' ' . $segundoNombre . ' ' . $primerApellido . ' ' . $segundoApellido . ',<br><br>';
        $mensaje .= '¡Bienvenido a Loto! Gracias por registrarte en nuestra plataforma.<br>';
        $mensaje .= 'A continuación, te proporcionamos la información de tu cuenta:<br>';
        $mensaje .= 'Usuario: ' . $usuarioRegistro . '<br>';
        $mensaje .= 'Correo electrónico: ' . $email . '<br>';

        // Llamar a la función enviarCorreo
        return enviarCorreo($email, 'Bienvenido a Loto', $mensaje);
    }

}


