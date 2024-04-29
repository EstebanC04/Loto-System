<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'view/include/header_index.php'; ?>
</head>
<body>
    <div class ="container-carrusel" >
        <h2 class="text-center mt-5 mb-4">¡Descubre nuestras categorías!</h2>
        <div class="items"> 
            <?php
            include 'model/conexion.php';
            include 'model/entities/Categoria.php';
            $categorias = Categoria::getAllCategorias($conn);
            foreach ($categorias as $categoria) {
            ?>
                <div class="card-product">
                    <img data-lazy="<?php echo $categoria->imagen; ?>" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $categoria->categoria; ?></h5>
                        <button class="ver-productos-btn" data-id="<?php echo $categoria->idCategoria; ?>">Ver productos</button>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <!-- Modal para mostrar los productos -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modal-title">Productos de la categoría: </h2>
            <div id="productos-container" class="row">
                <!-- Aquí se mostrarán los productos -->
            </div>
        </div>
    </div>
    <!-- Quiénes somos-->
     <div class="container mt-4 image-section" id="quienes-somos">
        <img src="/loto_system/assets/images/banners/baner1.jpg" alt="Imagen Quiénes Somos">
        <div class="overlay-text">
                <h2><a href="#top">Inicio</a> / Quiénes Somos</h2>
            </div>
        </div>
        <div class="container mt-2">
            <div class="row">
                    <div class="col-md-12 text-center">
                        <h2>Nuestra Historia</h2>
                    </div>
                </div>
            </div>
        <div class="owl-carousel owl-theme mt-4">
            <div class="item">
                <img src="../loto_system/assets/images/carrusel/Creacion emprendimiento.jpeg" alt="Creación Emprendimiento" class="timeline-img" width="420" height="308">
                <h5>Creación Emprendimiento</h5>
                <time datetime="2015">2015</time>
            </div>
            <div class="item">
                <img src="../loto_system/assets/images/carrusel/Primeros clientes.jpg" alt="Primeros clientes" class="timeline-img" width="420" height="308">
                <h5>Primeros clientes</h5>
                <time datetime="2015">2015</time>
            </div>
            <div class="item">
                <img src="../loto_system/assets/images/carrusel/Punto Fisico.jpg" alt="Creación Primer punto Fisico" class="timeline-img" width="420" height="308">
                <h5>Creación Primer punto Fisico</h5>
                <time datetime="2015">2016</time>
            </div>
            <div class="item">
                <img src="../loto_system/assets/images/carrusel/Fisico En Otra Ciudad.jpg" alt="Creación Primer Punto En Otra Ciudad" class="timeline-img" width="420" height="308">
                <h5>Creación Primer Punto En Otra Ciudad</h5>
                <time datetime="2015">2018</time>
            </div>
            <div class="item">
                <img src="/loto/assets/images/carrusel/Mejor Año Ventas.jpg" alt="Mejor año de ventas" class="timeline-img" width="420" height="308">
                <h5>Mejor año de ventas</h5>
                <time datetime="2015">2021</time>
            </div>
            <div class="item">
                <img src="/loto/assets/images/carrusel/pagina web.png" alt="Creacion Pagina Web" class="timeline-img" width="420" height="308">
                <h5>Creacion Pagina Web</h5>
                <time datetime="2015">2023</time>
            </div>
        </div>
    </div>


</body>
</html>
