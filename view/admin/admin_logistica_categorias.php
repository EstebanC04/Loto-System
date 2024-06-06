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
                   <h2>Categorías</h2>
                   <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalInsertCategoria">Registrar Categoría</button>
                   <table id="tablaCategorias" class="table">
                       <thead>
                           <tr>
                               <th>ID</th>                             
                               <th>Categoria</th>
                               <th>Estado</th>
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
       <!-- Modal para insertar nueva categoría -->
        <div class="modal fade" id="modalInsertCategoria" tabindex="-1" role="dialog" aria-labelledby="modalInsertCategoriaLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalInsertCategoriaLabel">Crear Nueva Categoría</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formInsertCategoria" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="categoria">Categoría</label>
                                <input type="text" class="form-control" id="categoria" name="categoria" required>
                            </div>
                            <div class="form-group">
                                <label for="imagen">Imagen</label>
                                <input type="file" class="form-control-file" id="imagen" name="imagen" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

       <!-- Modal para editar categoría -->
        <div class="modal fade" id="modalEditCategoria" tabindex="-1" role="dialog" aria-labelledby="modalEditCategoriaLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditCategoriaLabel">Editar Categoría</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditCategoria" enctype="multipart/form-data">
                            <input type="hidden" id="edit_idCategoria" name="idCategoria">
                            <div class="form-group">
                                <label for="edit_categoria">Categoría</label>
                                <input type="text" class="form-control" id="edit_categoria" name="categoria" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_imagen">Imagen</label>
                                <input type="file" class="form-control-file" id="edit_imagen" name="imagen" accept="image/*">
                                <img id="current_imagen" src="" alt="Imagen actual" style="max-width: 100px; max-height: 100px;">
                            </div>
                            <div class="form-group">
                                <label for="edit_estado">Estado</label>
                                <select class="form-control" id="edit_estado" name="idEstado" required>
                                    <!-- Opciones de estado se cargarán aquí -->
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
       
       <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
       <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>            
       <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
       <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
       <script>
          $(document).ready(function() {
    // Inicializar el DataTable
            var tablaCategorias = $('#tablaCategorias').DataTable({
                "ajax": {
                    "url": "/loto/controller/controllerCategoria.php?action=getCategorias",
                    "dataSrc": ""
                },
                "columns": [
                    { "data": "idCategoria" },         
                    { "data": "categoria" },
                    { "data": "estado" },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            return '<button type="button" class="btn btn-primary btn-sm editar" data-toggle="modal" data-target="#modalEditCategoria" data-id="' + row.idCategoria + '">Editar</button>';
                        }
                    }
                ]
            });

            // Evento click para abrir modal de edición
            $('#tablaCategorias tbody').on('click', 'button.editar', function () {
                var idCategoria = $(this).data('id');

                // Cargar datos de la categoría en el modal
                $.ajax({
                    type: 'GET',
                    url: '/loto/controller/controllerCategoria.php?action=getCategoria&idCategoria=' + idCategoria,
                    success: function(response) {
                        var data = JSON.parse(response);
                        if (data) {
                            $('#edit_idCategoria').val(data.idCategoria);
                            $('#edit_categoria').val(data.categoria);
                            $('#current_imagen').attr('src', data.imagen);
                            cargarEstados(data.idEstado); // Cargar lista de estados
                        }
                    }
                });
            });

            // Cargar lista de estados en el modal de edición
            function cargarEstados(selectedEstado) {
                $.ajax({
                    type: 'GET',
                    url: '/loto/controller/controllerCategoria.php?action=getEstados',
                    success: function(response) {
                        var estados = JSON.parse(response);
                        var options = '';
                        for (var i = 0; i < estados.length; i++) {
                            var selected = estados[i].idEstado == selectedEstado ? 'selected' : '';
                            options += '<option value="' + estados[i].idEstado + '" ' + selected + '>' + estados[i].estado + '</option>';
                        }
                        $('#edit_estado').html(options);
                    }
                });
            }

            // Capturar el evento submit del formulario de edición de categoría
            $('#formEditCategoria').on('submit', function(event) {
                event.preventDefault(); // Evitar que la página se recargue al enviar el formulario

                // Obtener los datos del formulario
                var formData = new FormData($(this)[0]);

                // Realizar una petición AJAX al servidor
                $.ajax({
                    type: 'POST',
                    url: '/loto/controller/controllerCategoria.php?action=editCategoria',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        var data = JSON.parse(response);
                        if (data.edited) {
                            // Mostrar mensaje de éxito
                            $('#message').html('<div class="alert alert-success" role="alert">Categoría editada correctamente</div>');
                            // Cerrar el modal
                            $('#modalEditCategoria').modal('hide');
                            // Recargar el DataTable para mostrar los cambios
                            tablaCategorias.ajax.reload();
                        } else {
                            // Mostrar mensaje de error
                            $('#message').html('<div class="alert alert-danger" role="alert">Error al editar la categoría</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });

       </script>
   </body>
</html>
