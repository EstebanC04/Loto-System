<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loto Binestar & Vida</title>
    <link rel="icon" href="/loto/assets/images/logo/lotoicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/loto/assets/css/cliente.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="/loto/assets/images/logo/logo-loto.png" alt="Logo" style="max-height: 40px;" href="/loto/index.php" >
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/loto/">Catálogo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/loto/#quienes-somos">Mis Compras</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/loto/#contacto">Perfil</a>
                        </li>            
                    </ul>                    
                </div>
                <div id="iconos_derecha">
                <a href="#" id="cart-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count">0</span> <!-- Aquí se mostrará el número de productos -->
                </a>
                <div class="dropdown-menu" aria-labelledby="cart-icon">
                    <div id="cart-items">
                        <!-- Los productos del carrito se agregarán aquí de forma dinámica -->
                    </div>
                    <a href="#" id="cart-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="cart-footer">
                        <span id="cart-total-price">Total: $0</span>
                        <button id="btnOpenModal" class="btn btn-primary">Finalizar Compra</button> 
                    </div>
                </div>
                <div class="dropdown">
                    <a href="#" id="user-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user"></i>  <!-- Este es el ícono del usuario que estaba faltando -->
                    </a>
                    <div class="dropdown-menu" aria-labelledby="user-icon">
                        <a class="dropdown-item" href="#">Nombre: <?php echo $nombreCompleto; ?></a>
                        <a class="dropdown-item" href="#">Dirección: <?php echo $direccionCompleta; ?></a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="../../models/db_logout.php">Cerrar Sesión</a>
                    </div>
                </div>  
            </div>
        </nav>
    </header>
    <div id="loader-wrapper">
        <div id="loader"></div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="/loto/assets/js/cliente.js"></script>
</body>
</html>
