<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'view/include/header_index.php'; ?>
</head>
<body>
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <?php
            include 'model/conexion.php';
            include 'model/entities/Categoria.php';         

            $categorias = Categoria::getAllCategorias($conn);

            // Iterar sobre las categorías y generar los slides del carrusel
            $i = 0;
            foreach ($categorias as $categoria) {
                $activeClass = ($i == 0) ? 'active' : '';
                ?>
                <div class="carousel-item <?php echo $activeClass; ?>">
                    <div class="carousel-image-container">
                        <img src="<?php echo $categoria->imagen; ?>" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-caption d-none d-md-block">
                        <h5><?php echo $categoria->categoria; ?></h5>
                        <!-- Agregar aquí el estilo de botón -->
                    </div>
                </div>
                <?php
                $i++;
            }
            ?>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>    
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
</body>
</html>
    