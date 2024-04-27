<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'view/include/header_index.php'; ?>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="carousel" class="carousel">
        <div class="arrow arrow-left" onclick="moveLeft()"><i class="fi-arrow-left"></i></div>
        <div class="items-container">
            <?php 
            include 'model/conexion.php';
            include 'model/entities/Categoria.php';         

            $categorias = Categoria::getAllCategorias($conn);

            $totalCategorias = count($categorias);

            // Iterar sobre las categorías y generar los slides del carrusel
            foreach ($categorias as $index => $categoria) {
                $activeClass = ($index < 3) ? 'active' : '';
                $imagePath = $categoria->imagen;
                echo '<div class="item ' . $activeClass . '" onclick="redirect(\'' . $categoria->url . '\')">';
                echo '<img src="' . $imagePath . '" alt="' . $categoria->categoria . '" class="category-image">';
                echo '<h5 class="category-title">' . $categoria->categoria . '</h5>';
                echo '</div>';
            }

            // Si hay menos de 3 categorías, mostrar categorías repetidas para llenar el carrusel
            if ($totalCategorias < 3) {
                $remaining = 3 - $totalCategorias;
                for ($i = 0; $i < $remaining; $i++) {
                    $categoria = $categorias[$i % $totalCategorias];
                    $imagePath = $categoria->imagen;
                    echo '<div class="item" onclick="redirect(\'' . $categoria->url . '\')">';
                    echo '<img src="' . $imagePath . '" alt="' . $categoria->categoria . '" class="category-image">';
                    echo '<h5 class="category-title">' . $categoria->categoria . '</h5>';
                    echo '</div>';
                }
            }
            ?>
        </div>
        <div class="arrow arrow-right" onclick="moveRight()"><i class="fi-arrow-right"></i></div>
    </div>

    <script src="carousel.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
