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
            <img src="/loto/assets/images/banners/baner1.jpg" alt="Imagen Quiénes Somos">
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
                    <img src="/loto/assets/images/carrusel/Creacion emprendimiento.jpeg" alt="Creación Emprendimiento" class="timeline-img" width="420" height="308">
                    <h5>Creación Emprendimiento</h5>
                    <time datetime="2015">2015</time>
                </div>
                <div class="item">
                    <img src="/loto/assets/images/carrusel/Primeros clientes.jpg" alt="Primeros clientes" class="timeline-img" width="420" height="308">
                    <h5>Primeros clientes</h5>
                    <time datetime="2015">2015</time>
                </div>
                <div class="item">
                    <img src="/loto/assets/images/carrusel/Punto Fisico.jpg" alt="Creación Primer punto Fisico" class="timeline-img" width="420" height="308">
                    <h5>Creación Primer punto Fisico</h5>
                    <time datetime="2015">2016</time>
                </div>
                <div class="item">
                    <img src="/loto/assets/images/carrusel/Fisico En Otra Ciudad.jpg" alt="Creación Primer Punto En Otra Ciudad" class="timeline-img" width="420" height="308">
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
        <!-- Nuestro equipo-->
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2>Nuestro Equipo</h2>
                </div>
            </div>
            <div class="row">
                <!-- Perfil 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card card-profile">
                        <img src="/loto/assets/images/users/Cardenas.jpg" alt="Esteban Cárdenas" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Esteban Cárdenas</h5>
                            <p class="card-text">Desarrolador Web.
                                Mi trabajo consiste en crear y mantener sitios web,
                                utilizando lenguajes de programación y
                                tecnologías web para asegurar su funcionamiento y
                                apariencia en internet.</p>
                        </div>
                    </div>
                </div>
                <!-- Perfil 2 -->
                <div class="col-md-4 mb-4">
                <div class="card card-profile">
                        <img src="/loto/assets/images/users/user.png" alt="Juan Moreno" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Juan Moreno</h5>
                            <p class="card-text">Administrador Base de Datos.
                                Mi trabajo principal implica recolectar,
                                procesar y analizar conjuntos de datos
                                para obtener información.</p>
                        </div>
                    </div>
                </div>
                <!-- Perfil 3 -->
                <div class="col-md-4 mb-4">
                <div class="card card-profile">
                        <img src="/loto/assets/images/users/Tejada.jpg" alt="Edwin Tejada" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Edwin Tejada</h5>
                            <p class="card-text">diseñador web.
                                Mi trabajo consiste en crear sitios web visualmente atractivos y
                                funcionales para ofrecer una buena experiencia al usuario.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center"> <!-- Esta clase centrará las columnas en la fila -->
                <!-- Perfil 4 -->
                <div class="col-md-4 mb-4">
                <div class="card card-profile">
                        <img src="/loto/assets/images/users/user.png" alt="Cristian Moreno" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Cristian Moreno</h5>
                            <p class="card-text">Desarrolador Web.
                                Mi trabajo es crear elementos visuales,
                                como logotipos, gráficos y diseños,
                                para transmitir.</p>
                        </div>
                    </div>
                </div>
                <!-- Perfil 5 -->
                <div class="col-md-4 mb-4">
                <div class="card card-profile">
                        <img src="/loto/assets/images/users/user.png" alt="Santiago Morales" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Santiago Morales</h5>
                            <p class="card-text">Analista de Procesos.
                                Me dedico a examinar y mejorar los flujos de trabajo y
                                operaciones de una organización.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
          <!-- Contacto -->
        <div class="container mt-4 image-section" id="contacto">
            <img src="/loto/assets/images/banners/baner2.jpg" alt="Imagen Contacto">
            <div class="overlay-text">
                <h2><a href="#top">Inicio</a> / Contacto</h2>
        </div>
            <p>Hola mundo</p>
                algo lindo
                hola
            </div>  <div>
                
                <p>Hola mundo</p>
                algo feo
                hola
            </div>
    </body>
</html>
