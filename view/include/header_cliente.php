<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loto Bienestar & Vida</title>
    <link rel="icon" href="/loto/assets/images/logo/lotoicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/loto/assets/css/cliente.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
    <body>
        <?php
            session_start();

            // Verificar si el usuario ha iniciado sesión antes de acceder a los datos del cliente
            if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
                header("Location: /loto/index_log.php");
                exit;
            }

            include_once '../../../model/conexion.php';
            include_once '../../../model/entities/Persona.php'; 
            include_once '../../../model/entities/Direccion.php';
            include_once '../../../model/entities/Usuario.php';

            // Llamar a la función para obtener los datos del cliente después de verificar la sesión
            $datosCliente = obtenerDatosClienteHeader($conn);
            $nombreCompleto = $datosCliente['nombre'];
            $direccionCompleta = $datosCliente['direccion']; 

            // Obtener el nombre de usuario de la sesión
            $usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';

            function obtenerDatosClienteHeader($conn) {
                $nombreCompleto = "Invitado";
                $direccionCompleta = "Dirección no disponible";

                if(isset($_SESSION['idPersona'])) {
                    $idPersona = $_SESSION['idPersona'];

                    // Consultar la información del cliente utilizando la entidad Persona
                    $cliente = Persona::getById($conn, $idPersona);
                    if ($cliente) {
                        $nombreCompleto = $cliente['primNombre'] . ' ' . $cliente['secNombre'] . ' ' . $cliente['primApellido'] . ' ' . $cliente['secApellido'];
                    }

                    // Obtener la dirección completa utilizando la entidad Direccion
                    $direccionCompleta = Direccion::getDireccionCompleta($conn, $idPersona);          

                }                
                return array('nombre' => $nombreCompleto, 'direccion' => $direccionCompleta );
            }
        ?>
        <header>
            <nav class="navbar">
                <div class="nav-left">
                    <span class="menu-icon" onclick="openNav()">&#9776;</span>
                    <a href="/loto/view/ventas/cliente/cliente.php" class="navbar-brand">
                        <img src="/loto/assets/images/logo/logo-loto.png" alt="Logo" class="logo">
                    </a>
                </div>
                <div class="nav-right" id="iconos_derecha">
                    <a href="#" id="cart-icon" class="nav-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count">0</span>
                    </a>
                    <div class="dropdown">
                        <a href="#" id="user-icon" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user"></i> <span class="nav-text"></span>                          
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="user-icon">                           
                            <span class="dropdown-item"><?php echo $nombreCompleto; ?></span>
                            <div class="dropdown-divider"></div>
                            <span class="dropdown-item"><?php echo $direccionCompleta; ?></span>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/loto/view/ventas/cliente/cliente_compras.php">Mi Perfil</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/loto/controller/controllerCloseSesion.php">Cerrar Sesión</a>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <div id="mySidenav" class="sidebar">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <a href="/loto/view/ventas/cliente/cliente.php">Catálogo</a>
            <a href="/loto/view/ventas/cliente/cliente_compras.php">Mis Compras</a>
        </div>

        <div id="loader-wrapper">
            <div id="loader"></div>
        </div>
            <!--Modal Carrito-->
        <div id="carritoModal" class="modal">
            <div class="carrito-content">
                <span class="close">&times;</span>
                <div id="carritoModalBody"></div>
            </div>
        </div>

        <!-- Contenedor del carrito -->
        <div id="cart-items">
            <!-- Aquí se mostrarán los elementos del carrito -->
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="/loto/assets/js/cliente.js"></script>

    </body>
</html>
