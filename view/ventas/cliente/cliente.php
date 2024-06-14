    <!DOCTYPE html>
    <html lang="es">
    <head>
        <?php include '../../include/header_cliente.php'; ?>
    </head>

     <?php 
     include '../../../controller/controllerCliente.php';
     ?>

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
                       <option value="0-15000">$0 - $15.000</option>
                       <option value="16000-30000">$16.000 - $30.000</option>
                       <option value="31000-50000">$31.000 - $50.000</option>
                       <option value="51000-80000">$51.000 - $80.000</option>
                       <option value="81000-100000">$81.000 - $100.000</option>
                       <option value="101000-500000">$101.000 o mayor</option>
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
