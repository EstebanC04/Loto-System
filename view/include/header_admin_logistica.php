<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loto System - Admin</title>
    <link rel="icon" href="/loto/assets/images/logo/lotoicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/loto/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
        }
    </style>        
</head>
<body>
    <?php
        session_start();

        // Verificar si el usuario ha iniciado sesión antes de acceder a los datos del cliente
        if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
            header("Location: /loto/index_log.php");
            exit;
        }

        include_once '../../model/conexion.php';
        include_once '../../model/entities/Persona.php';
        include_once '../../model/entities/Usuario.php';

        // Llamar a la función para obtener los datos del usuario después de verificar la sesión
        $datosUsuario = obtenerDatosUsuarioHeader($conn);
        $nombreCompleto = $datosUsuario['nombre'];
        $rol = $datosUsuario['rol'];

        function obtenerDatosUsuarioHeader($conn) {
            $nombreCompleto = "Invitado";
            $rolPerfil = "";

            if(isset($_SESSION['idPersona'])) {
                $idPersona = $_SESSION['idPersona'];

                // Consultar la información del usuario utilizando la entidad Persona
                $usuario = Persona::getById($conn, $idPersona);
                if ($usuario) {
                    $nombreCompleto = $usuario['primNombre'] . ' ' . $usuario['primApellido'];
                    $rolPerfil = $usuario['rol'];
                }
            }

            return array('nombre' => $nombreCompleto, 'rol' => $rolPerfil);
        }

        // Determinar la pestaña activa
        $current_page = basename($_SERVER['REQUEST_URI'], ".php");
    ?>
    <header>
        <nav class="navbar">
            <div class="nav-left">
                <span class="menu-icon" onclick="toggleNav()">&#9776;</span>
                <a href="/loto/view/admin/admin.php" class="navbar-brand">
                    <img src="/loto/assets/images/logo/logo-loto.png" alt="Logo" class="logo">
                </a>
            </div>
            <div class="nav-right" id="iconos_derecha">
                <div class="dropdown">
                    <a href="#" id="user-icon" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user"></i> <span class="nav-text"><?php echo $nombreCompleto;?></span>                          
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="user-icon">                            
                        <span class="dropdown-item"><?php echo $nombreCompleto; ?></span>
                        <div class="dropdown-divider"></div>
                        <span class="dropdown-item"><?php echo $rol; ?></span>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/loto/controller/controllerCloseSesion.php">Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div id="mySidenav" class="sidebar">
        <a href="/loto/view/admin/admin.php">Ventas</a>
        <a href="/loto/view/admin/admin_logistica_envios.php">Logística</a>
        <a href="/loto/view/admin/admin_usuarios.php">Usuarios</a>
    </div>
    <div id="overlay"></div>
    <div id="loader-wrapper">
        <div id="loader"></div>
    </div>
    <div class="container">
        <div class="tabs">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'admin_logistica_envios') ? 'active' : ''; ?>" href="/loto/view/admin/admin_logistica_envios.php">Envíos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'admin_logistica_productos') ? 'active' : ''; ?>" href="/loto/view/admin/admin_logistica_productos.php">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'admin_logistica_categorias') ? 'active' : ''; ?>" href="/loto/view/admin/admin_logistica_categorias.php">Categorías</a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>            
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="/loto/assets/js/admin.js"></script>
</body>
</html>
