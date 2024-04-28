<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'view/include/header_index.php'; ?>
</head>
<body>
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
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</body>
</html>
    