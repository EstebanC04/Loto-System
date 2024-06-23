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
        <div>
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
        <div class="col-md-6 mb-4">
            <div class="card card-profile">
                <img src="/loto/assets/images/users/productowner.jpg" alt="Esteban Cárdenas" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Esteban Cárdenas</h5>
                    <p class="card-text">Product Owner.
                        Maximizar el valor del equipo es su responsabilidad.
                        Gran conocedor del negocio, gestiona el product backlog.
                        Conoce metricas cuantitativas y cualitativas del negocio
                        para medir y validar el impacto o el valor, incluyendo el rol.</p>
                </div>
            </div>
        </div>
        <!-- Perfil 2 -->
        <div class="col-md-6 mb-4">
            <div class="card card-profile">
                <img src="/loto/assets/images/users/user.png" alt="Juan Moreno" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Juan Moreno</h5>
                    <p class="card-text">Scrum Master.
                        Lidera y sirve a los equipos en la gestion agil.
                        Promueve la autoorganizacion y responsabilidad.
                        Soluciona o ayuda a solucionar impedimentos.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Perfil 3 -->
        <div class="col-md-6 mb-4">
            <div class="card card-profile">
                <img src="/loto/assets/images/users/Developer_1.jpg" alt="Edwin Tejada" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Edwin Tejada</h5>
                    <p class="card-text">Development Team 1.
                        Incluye todas las habilidades para crear
                        funcionalidades incrementables de software
                        acabado y entregable.
                        Los miembros son autoorganizados y responsables.
                        No existen roles ni subequipos.</p>
                </div>
            </div>
        </div>
        <!-- Perfil 4 -->
        <div class="col-md-6 mb-4">
            <div class="card card-profile">
                <img src="/loto/assets/images/users/Developer_2.jpeg" alt="Cristian Moreno" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Cristian Moreno</h5>
                    <p class="card-text">Development Team 2.
                        Incluye todas las habilidades para crear
                        funcionalidades incrementables de software
                        acabado y entregable.
                        Los miembros son autoorganizados y responsables.
                        No existen roles ni subequipos.</p>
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
        </div>
        <section class="section section-md section-first bg-default">
            <div class="container">
              <div class="row row-30 justify-content-center">
                <div class="col-sm-8 col-md-6 col-lg-4">
                  <article class="box-contacts">
                    <div class="box-contacts-body">
                      <div class="box-contacts-icon fl-bigmug-line-cellphone55"></div>
                      <div class="box-contacts-decor"></div>
                      <p class="box-contacts-link"><a ">+57 3234393755</a></p>
                      <p class="box-contacts-link"><a ">+57 3023325657</a></p>
                    </div>
                  </article>
                </div>
                <div class="col-sm-8 col-md-6 col-lg-4">
                  <article class="box-contacts">
                    <div class="box-contacts-body">
                      <div class="box-contacts-icon fl-bigmug-line-up104"></div>
                      <div class="box-contacts-decor"></div>
                      <p class="box-contacts-link"><a>Bogota D.C</a></p>
                      <p class="box-contacts-link"><a>Kr 13 #65-10</a></p>
                    </div>
                  </article>
                </div>
                <div class="col-sm-8 col-md-6 col-lg-4">
                  <article class="box-contacts">
                    <div class="box-contacts-body">
                      <div class="box-contacts-icon fl-bigmug-line-chat55"></div>
                      <div class="box-contacts-decor"></div>
                      <p class="box-contacts-link"><a href="mailto:#">Lotobienestar&vida@gmail.com</a></p>
                      <p class="box-contacts-link"><a href="mailto:#">Lotosystem@gmail.com</a></p>
                    </div>
                  </article>
                </div>
              </div>
            </div>
        </section>
        <footer class="section footer-variant-2 footer-modern context-dark section-top-image section-top-image-dark">
            <div class="footer-variant-2-content">
              <div class="container">
                <div class="row row-40 justify-content-between">
                  <div class="footer-content-wrapper">
                    <div class="footer-info">
                      <div class="footer-brand">
                        <a href="index.php">
                          <img src="/loto/assets/images/logo/logo-loto_.png" alt="" width="150" height="100"/>
                        </a>
                      </div>
                      <p>Loto Bienestar & Vida es una empresa de aromaterapia ubicada en Bogotá D.C. Ofrecemos kits y productos saludables a nuestros clientes.</p>
                    </div>
                    <div class="footer-contacts-column">
                      <ul class="footer-contacts">
                        <li>
                          <div class="unit unit-spacing-xs">
                            <div class="unit-left">
                              <span class="icon fa fa-phone"></span>
                            </div>
                            <div class="unit-body">
                              <a class="link-phone" href="tel:+573125604219">+57 3125604219</a>
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="unit unit-spacing-xs">
                            <div class="unit-left">
                              <span class="icon fa fa-clock-o"></span>
                            </div>
                            <div class="unit-body">
                              <p>Lunes-Domingo: 07:00AM - 05:00PM</p>
                            </div>
                          </div>
                        </li>
                        <li>
                          <div class="unit unit-spacing-xs">
                            <div class="unit-left">
                              <span class="icon fa fa-location-arrow"></span>
                            </div>
                            <div class="unit-body">
                              <a class="link-location" href="#">Bogotá D.C</a>
                            </div>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="footer-variant-2-bottom-panel">
              <div class="container">
                <div class="group-sm group-sm-justify">
                  <p class="rights">
                    <span>&copy;&nbsp;</span><span class="copyright-year"></span> <span>Loto System</span>. All rights reserved
                  </p>
                  <p class="rights">Design&nbsp;by&nbsp;Scrum Team 02</p>
                </div>
              </div>
            </div>
          </footer>
    </body>
</html>
