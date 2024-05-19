<!DOCTYPE html>
<html lang="es">
<head>
    <?php include '../../include/header_cliente.php'; ?>
</head>
    <body>
        <div class="container">
           <div class="search-filter-bar">
               <input type="text" id="search-bar" placeholder="Buscar productos...">
               <select id="filter-category">
                   <option value="">Todas las Categorías</option>
                   <!-- Agregar categorías dinámicamente -->
                   <?php
                   include '/loto/model/conexion.php';
                   include '/loto/model/entities/Categoria.php';

                   $categorias = Categoria::getAllCategorias($conn);
                   foreach ($categorias as $categoria) {
                       echo "<option value='{$categoria->idCategoria}'>{$categoria->categoria}</option>";
                   }
                   ?>
               </select>
               <select id="filter-price">
                   <option value="">Todos los Precios</option>
                   <option value="0-50">0 - 50</option>
                   <option value="51-100">51 - 100</option>
                   <option value="101-200">101 - 200</option>
                   <option value="201-500">201 - 500</option>
                   <option value="501-1000">501 - 1000</option>
                   <option value="1001-2000">1001 - 2000</option>
               </select>
               <select id="sort-options">
                   <option value="">Ordenar</option>
                   <option value="az">A-Z</option>
                   <option value="za">Z-A</option>
                   <option value="low-high">Precio: Bajo a Alto</option>
                   <option value="high-low">Precio: Alto a Bajo</option>
               </select>
           </div>
           <div id="product-catalog" class="row">
               <!-- Aquí se mostrarán los productos -->
           </div>
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    </body>
</html>
