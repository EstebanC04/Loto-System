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
</body>
</html>
    