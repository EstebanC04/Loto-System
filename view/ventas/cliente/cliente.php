<!DOCTYPE html>
<html lang="es">
<head>
    <?php include '../../include/header_cliente.php'; ?>
</head>
<body>
    <?php 
    include '../../../controller/controllerCliente.php';
    ?>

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
            <?php
            include '/loto/model/entities/Producto.php';

            $productos = Producto::getAll($conn);
            foreach ($productos as $producto) {
                echo "<div class='col-md-4'>";
                echo "<div class='card'>";
                echo "<img src='{$producto['imagen']}' class='card-img-top' alt='{$producto['nombre']}'>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>{$producto['nombre']}</h5>";
                echo "<p class='card-text'>{$producto['descripcion']}</p>";
                echo "<p class='card-text'>Precio: \${$producto['precio']}</p>";
                echo "<button class='btn btn-primary' onclick=\"abrirModal('{$producto['idProducto']}', '{$producto['nombre']}', '{$producto['imagen']}', '{$producto['precio']}')\">Agregar al Carrito</button>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

    <!-- Modal para registrar una compra -->
    <div class="modal fade" id="compraModal" tabindex="-1" aria-labelledby="compraModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="compraModalLabel">Registrar Compra</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="compraForm">
                        <div class="form-group">
                            <label for="nombreProducto">Nombre del Producto</label>
                            <input type="text" class="form-control" id="nombreProducto" readonly>
                        </div>
                        <div class="form-group">
                            <label for="imagenProducto">Imagen</label>
                            <img id="imagenProducto" class="img-fluid" src="" alt="Imagen del Producto">
                        </div>
                        <div class="form-group">
                            <label for="costoProducto">Costo</label>
                            <input type="text" class="form-control" id="costoProducto" readonly>
                        </div>
                        <div class="form-group">
                            <label for="cantidadProducto">Cantidad</label>
                            <input type="number" class="form-control" id="cantidadProducto" min="1" value="1">
                        </div>
                        <button type="button" class="btn btn-primary" onclick="agregarAlCarrito()">Agregar al Carrito</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>        
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="/loto/assets/js/cliente.js"></script>
    <script>
        function abrirModal(idProducto, nombreProducto, imagenProducto, costoProducto) {
            $('#nombreProducto').val(nombreProducto);
            $('#imagenProducto').attr('src', imagenProducto);
            $('#costoProducto').val(costoProducto);
            $('#compraModal').modal('show');
        }

        function agregarAlCarrito() {
            var idProducto = $('#idProducto').val();
            var cantidad = $('#cantidadProducto').val();
            $.post('/loto/controller/controllerCarrito.php', {
                action: 'agregar',
                idProducto: idProducto,
                cantidad: cantidad
            }, function(response) {
                alert('Producto agregado al carrito');
                $('#compraModal').modal('hide');
            });
        }
    </script>
</body>
</html>
