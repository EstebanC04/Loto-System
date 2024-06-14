<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include '../include/header_admin_logistica.php'; ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
        <style>

            /* Estilos generales de botones */
            .btn-primary, .btn-info, .btn-success, .btn-danger {
                background-color: #57b572;
                color: white;
                border: 1px solid #57b572;
                transition: background-color 0.3s, color 0.3s, border 0.3s;
            }

            .btn-primary:hover, .btn-info:hover, .btn-success:hover, .btn-danger:hover {
                background-color: white;
                color: #57b572;
                border: 1px solid #57b572;
            }

            /* Botón para DataTable */
            .button-container {
                position: relative;
                width: 90%;
                margin: 0 auto;
                height: 50px;
                margin-bottom: 20px;
            }

            .button-container button {
                position: absolute;
                top: 0;
                right: 0;
                background-color: #57b572;
                color: white;
                border: none;
                padding: 8px 12px;
                cursor: pointer;
                transition: background-color 0.3s, color 0.3s;
            }

            </style>
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>Productos</h2>
                    <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalInsertProducto">Registrar Producto</button>
                    <button class="btn btn-info mb-3" data-toggle="modal" data-target="#indicadoresModal">Indicadores</button>
                    <table id="tablaProductos" class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Valor</th>
                                <th>Imagen</th>
                                <th>Cantidad</th>
                                <th>Almacen</th>
                                <th>Categoría</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Aquí se cargarán dinámicamente las filas del DataTable -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal para insertar nuevo producto -->
        <div class="modal fade" id="modalInsertProducto" tabindex="-1" role="dialog" aria-labelledby="modalInsertProductoLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalInsertProductoLabel">Crear Nuevo Producto</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formInsertProducto" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="producto">Producto</label>
                                <input type="text" class="form-control" id="producto" name="producto" required>
                            </div>
                            <div class="form-group">
                                <label for="valorProducto">Valor</label>
                                <input type="number" class="form-control" id="valorProducto" name="valorProducto" required>
                            </div>
                            <div class="form-group">
                                <label for="imagen">Imagen</label>
                                <input type="file" class="form-control-file" id="imagen" name="imagen" accept="image/*" required>
                            </div>
                            <div class="form-group">
                                <label for="cantProducto">Cantidad</label>
                                <input type="number" class="form-control" id="cantProducto" name="cantProducto" required>
                            </div>
                            <div class="form-group">
                                <label for="idAlmacen">Almacén</label>
                                <select class="form-control" id="idAlmacen" name="idAlmacen" required>
                                    <!-- Opciones de almacén se cargarán aquí -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="idCategoria">Categoría</label>
                                <select class="form-control" id="idCategoria" name="idCategoria" required>
                                    <!-- Opciones de categoría se cargarán aquí -->
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para editar producto -->
        <div class="modal fade" id="modalEditProducto" tabindex="-1" role="dialog" aria-labelledby="modalEditProductoLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditProductoLabel">Editar Producto</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditProducto" enctype="multipart/form-data">
                            <input type="hidden" id="edit_idProducto" name="idProducto">
                            <div class="form-group">
                                <label for="edit_producto">Producto</label>
                                <input type="text" class="form-control" id="edit_producto" name="producto" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_valorProducto">Valor</label>
                                <input type="number" class="form-control" id="edit_valorProducto" name="valorProducto" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_imagen">Imagen</label>
                                <input type="file" class="form-control-file" id="edit_imagen" name="imagen" accept="image/*">
                                <img id="current_imagen" src="" alt="Imagen actual" style="max-width: 100px; max-height: 100px;">
                            </div>
                            <div class="form-group">
                                <label for="edit_cantProducto">Cantidad</label>
                                <input type="number" class="form-control" id="edit_cantProducto" name="cantProducto" required>
                            </div>
                            <div class="form-group">
                                <label for="idAlmacen">Almacén</label>
                                <select class="form-control" id="idAlmacen" name="idAlmacen" required>
                                    
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="idCategoria">Categoría</label>
                                <select class="form-control" id="idCategoria" name="idCategoria" required>
                                    <option value="">Seleccione...</option>
                                    <!-- Opciones de categoría se cargarán aquí -->
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <!-- Modal para mostrar indicadores -->
            <div class="modal fade" id="indicadoresModal" tabindex="-1" role="dialog" aria-labelledby="indicadoresModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="indicadoresModalLabel">Indicadores</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- Aquí puedes añadir el contenido de tus indicadores -->
                            <p>Próximamente...</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>


        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script>
           $(document).ready(function() {
    // Inicializar el DataTable
    var tablaProductos = $('#tablaProductos').DataTable({
        "ajax": {
            "url": "/loto/controller/controllerProductos.php?action=getFilteredProducts",
            "dataSrc": ""
        },
        "columns": [
            { "data": "idProducto" },
            { "data": "producto" },
            { "data": "valorProducto" },
            {
                "data": "imagen",
                "render": function(data, type, row) {
                    return '<img src="' + data + '" style="max-width: 100px; max-height: 100px;">';
                }
            },
            { "data": "cantProducto" },
            { "data": "nombreAlmacen" },
            { "data": "nombreCategoria" },
            {
                "data": null,
                "render": function(data, type, row) {
                    return '<button type="button" class="btn btn-primary btn-sm editar" data-toggle="modal" data-target="#modalEditProducto" data-id="' + row.idProducto + '">Editar</button>';
                }
            }
        ]
    });

    // Evento click para abrir modal de edición
    $('#tablaProductos tbody').on('click', 'button.editar', function () {
        var idProducto = $(this).data('id');

        // Cargar datos del producto en el modal
        $.ajax({
            type: 'GET',
            url: '/loto/controller/controllerProductos.php?action=getProducto&idProducto=' + idProducto,
            success: function(response) {
                var data = JSON.parse(response);
                if (data) {
                    $('#edit_idProducto').val(data.idProducto);
                    $('#edit_producto').val(data.producto);
                    $('#edit_valorProducto').val(data.valorProducto);
                    $('#current_imagen').attr('src', data.imagen);
                    $('#edit_cantProducto').val(data.cantProducto);
                    cargarAlmacenes(data.idAlmacen, 'edit_idAlmacen');
                    cargarCategorias(data.idCategoria, 'edit_idCategoria');
                }
            }
        });
    });

    // Función para cargar categorías en el modal de edición
    function cargarCategorias(selectedCategoria, selectId) {
        $.ajax({
            type: 'GET',
            url: '/loto/controller/controllerProductos.php?action=getCategorias',
            success: function(response) {
                var categorias = JSON.parse(response);
                var options = '<option value="">Seleccione...</option>';
                for (var i = 0; i < categorias.length; i++) {
                    var selected = categorias[i].idCategoria == selectedCategoria ? 'selected' : '';
                    options += '<option value="' + categorias[i].idCategoria + '" ' + selected + '>' + categorias[i].categoria + '</option>';
                }
                $('#' + selectId).html(options);
            }
        });
    }

    // Función para cargar almacenes en el modal de edición
    function cargarAlmacenes(selectedAlmacen, selectId) {
        $.ajax({
            type: 'GET',
            url: '/loto/controller/controllerProductos.php?action=getAlmacenes',
            success: function(response) {
                var almacenes = JSON.parse(response);
                var options = '<option value="">Seleccione...</option>';
                for (var i = 0; i < almacenes.length; i++) {
                    var selected = almacenes[i].idAlmacen == selectedAlmacen ? 'selected' : '';
                    options += '<option value="' + almacenes[i].idAlmacen + '" ' + selected + '>' + almacenes[i].almacen + '</option>';
                }
                $('#' + selectId).html(options);
            }
        });
    }

    // Capturar el evento submit del formulario de edición de producto
    $('#formEditProducto').on('submit', function(event) {
        event.preventDefault(); // Evitar que la página se recargue al enviar el formulario

        // Obtener los datos del formulario
        var formData = new FormData($(this)[0]);
        if ($('#edit_imagen').get(0).files.length === 0) {
            // Si no se sube una nueva imagen, agregar la ruta de la imagen actual al FormData
            formData.append('current_imagen', $('#current_imagen').attr('src'));
        }

        // Realizar una petición AJAX al servidor
        $.ajax({
            type: 'POST',
            url: '/loto/controller/controllerProductos.php?action=editProducto',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                if (data.edited) {
                    // Mostrar mensaje de éxito
                    $('#message').html('<div class="alert alert-success" role="alert">Producto editado correctamente</div>');
                    // Cerrar el modal
                    $('#modalEditProducto').modal('hide');
                    // Recargar el DataTable para mostrar los cambios
                    tablaProductos.ajax.reload();
                } else {
                    // Mostrar mensaje de error
                    $('#message').html('<div class="alert alert-danger" role="alert">Error al editar el producto</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Cargar almacenes y categorías al abrir el modal de creación de producto
    $('#modalInsertProducto').on('show.bs.modal', function () {
        cargarAlmacenes(null, 'idAlmacen');
        cargarCategorias(null, 'idCategoria');
    });

    // Función para cargar almacenes en el modal de creación de producto
    function cargarAlmacenes(selectedAlmacen, selectId) {
        $.ajax({
            type: 'GET',
            url: '/loto/controller/controllerProductos.php?action=getAlmacenes',
            success: function(response) {
                var almacenes = JSON.parse(response);
                var options = '<option value="">Seleccione...</option>'; // Añadir la opción "Seleccione..." al inicio
                for (var i = 0; i < almacenes.length; i++) {
                    var selected = almacenes[i].idAlmacen == selectedAlmacen ? 'selected' : '';
                    options += '<option value="' + almacenes[i].idAlmacen + '" ' + selected + '>' + almacenes[i].almacen + '</option>';
                }
                $('#' + selectId).html(options);
            }
        });
    }

    // Función para cargar categorías en el modal de creación de producto
    function cargarCategorias(selectedCategoria, selectId) {
        $.ajax({
            type: 'GET',
            url: '/loto/controller/controllerProductos.php?action=getCategorias',
            success: function(response) {
                var categorias = JSON.parse(response);
                var options = '<option value="">Seleccione...</option>'; // Añadir la opción "Seleccione..." al inicio
                for (var i = 0; i < categorias.length; i++) {
                    var selected = categorias[i].idCategoria == selectedCategoria ? 'selected' : '';
                    options += '<option value="' + categorias[i].idCategoria + '" ' + selected + '>' + categorias[i].categoria + '</option>';
                }
                $('#' + selectId).html(options);
            }
        });
    }

});

        </script>
    </body>
</html>
