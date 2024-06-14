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
                <h2>Envíos</h2>
                <button class="btn btn-info mb-3" data-toggle="modal" data-target="#indicadoresModal">Indicadores</button>
                <table id="tablaEnvios" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Dirección</th>
                            <th>Fecha de Creación</th>
                            <th>Fecha de Actualización</th>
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

    <!-- Modal para editar envío -->
    <div class="modal fade" id="modalEditEnvio" tabindex="-1" role="dialog" aria-labelledby="modalEditEnvioLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditEnvioLabel">Editar Envío</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formEditEnvio">
                        <input type="hidden" id="edit_idEnvio" name="idEnvio">
                        <div class="form-group">
                            <label for="edit_cliente">Cliente</label>
                            <input type="text" class="form-control" id="edit_cliente" name="cliente" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="edit_direccion">Dirección</label>
                            <input type="text" class="form-control" id="edit_direccion" name="direccion" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="edit_estadoEnvio">Estado</label>
                            <select class="form-control" id="edit_estadoEnvio" name="estadoEnvio" required>
                                <!-- Opciones de estado se cargarán aquí -->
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
            var tablaEnvios = $('#tablaEnvios').DataTable({
                "ajax": {
                    "url": "/loto/controller/controllerEnvios.php?action=getFilteredEnvios",
                    "dataSrc": ""
                },
                "columns": [
                    { "data": "idEnvio" },
                    { "data": "cliente" },
                    { "data": "direccion" },
                    { "data": "fechaCreacion" },
                    { "data": "fechaActualizacion" },
                    { "data": "estadoEnvio" },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            return '<button type="button" class="btn btn-primary btn-sm editar" data-toggle="modal" data-target="#modalEditEnvio" data-id="' + row.idEnvio + '">Editar</button>';
                        }
                    }
                ]
            });

            // Evento click para abrir modal de edición
            $('#tablaEnvios tbody').on('click', 'button.editar', function () {
                var idEnvio = $(this).data('id');

                // Cargar datos del envío en el modal
                $.ajax({
                    type: 'GET',
                    url: '/loto/controller/controllerEnvios.php?action=getEnvio&idEnvio=' + idEnvio,
                    success: function(response) {
                        var data = JSON.parse(response);
                        if (data) {
                            $('#edit_idEnvio').val(data.idEnvio);
                            $('#edit_cliente').val(data.cliente);
                            $('#edit_direccion').val(data.direccion);
                            cargarEstados(data.idEstadoEnvio);
                        }
                    }
                });
            });

            // Función para cargar estados en el modal de edición
            function cargarEstados(selectedEstado) {
                $.ajax({
                    type: 'GET',
                    url: '/loto/controller/controllerEnvios.php?action=getEstados',
                    success: function(response) {
                        var estados = JSON.parse(response);
                        var options = '';
                        for (var i = 0; i < estados.length; i++) {
                            var selected = estados[i].idEstadoEnvio === selectedEstado ? 'selected' : '';
                            options += '<option value="' + estados[i].idEstadoEnvio + '" ' + selected + '>' + estados[i].estadoEnvio + '</option>';
                        }
                        $('#edit_estadoEnvio').html(options);
                    }
                });
            }

            // Capturar el evento submit del formulario de edición de envío
            $('#formEditEnvio').on('submit', function(event) {
                event.preventDefault(); // Evitar que la página se recargue al enviar el formulario

                // Obtener los datos del formulario
                var formData = $(this).serialize();

                // Realizar una petición AJAX al servidor
                $.ajax({
                    type: 'POST',
                    url: '/loto/controller/controllerEnvios.php?action=updateEnvio',
                    data: formData,
                    success: function(response) {
                        var data = JSON.parse(response);
                        if (data.success) {
                            alert('El envío ha sido actualizado correctamente.');
                            tablaEnvios.ajax.reload(); // Recargar los datos del DataTable
                            $('#modalEditEnvio').modal('hide'); // Ocultar el modal de edición
                        } else {
                            alert('Ha ocurrido un error al actualizar el envío.');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
