<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include '../include/header_admin.php'; ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
        <style>
            .container {
                margin-top: 130px;
            }
            .modal-footer .btn {
                margin-left: 10px;
            }
            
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
            <h2>Historial de Facturas</h2>
            <button class="btn btn-info mb-3" data-toggle="modal" data-target="#indicadoresModal">Indicadores</button>
            <table id="facturasTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID Factura</th>
                        <th>Fecha Facturación</th>
                        <th>Fecha Envío</th>
                        <th>Estado Envío</th>
                        <th>Total Factura</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="facturasTableBody">
                    <!-- Aquí se llenarán las facturas de manera dinámica -->
                </tbody>
            </table>
        </div>

        <!-- Modal para mostrar detalles de la factura -->
        <div class="modal fade" id="detalleModal" tabindex="-1" role="dialog" aria-labelledby="detalleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detalleModalLabel">Detalle de la Factura</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID Compra</th>
                                    <th>Imagen Producto</th>
                                    <th>Nombre Producto</th>
                                    <th>Valor Unitario</th>
                                    <th>Cantidad de Productos</th>
                                    <th>Total Compra</th>
                                </tr>
                            </thead>
                            <tbody id="detalleTableBody">
                                <!-- Aquí se llenarán los detalles de las compras de manera dinámica -->
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>            
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#facturasTable').DataTable({
                    "paging": true,
                    "lengthChange": false,
                    "searching": false,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false
                });

                cargarFacturas();

                function cargarFacturas() {
                    $.ajax({
                        url: '/loto/controller/controllerGetFacturasAdmin.php',
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            var facturasTableBody = $('#facturasTableBody');
                            facturasTableBody.empty();

                            response.forEach(function(factura) {
                                var row = `
                                    <tr>
                                        <td>${factura.idFactura}</td>
                                        <td>${factura.fechaFactura}</td>
                                        <td>${factura.fechaEnvio}</td>
                                        <td>${factura.estadoEnvio}</td>
                                        <td>${factura.totalFactura}</td> <!-- Se agrega el total de la factura -->
                                        <td>
                                            <button class="btn btn-primary ver-detalle" data-id="${factura.idFactura}">Ver Detalle</button>
                                            <button class="btn btn-secondary descargar-factura" data-id="${factura.idFactura}">Descargar Factura</button>
                                        </td>
                                    </tr>
                                `;
                                facturasTableBody.append(row);
                            });

                            $('.ver-detalle').click(function() {
                                var idFactura = $(this).data('id');
                                cargarDetalleFactura(idFactura);
                            });

                            $('.descargar-factura').click(function() {
                                var idFactura = $(this).data('id');
                                descargarFactura(idFactura);
                            });
                        }
                    });
                }

                function cargarDetalleFactura(idFactura) {
                    $.ajax({
                        url: '/loto/controller/controllerGetDetalleFactura.php',
                        method: 'GET',
                        data: { idFactura: idFactura },
                        dataType: 'json',
                        success: function(response) {
                            var detalleTableBody = $('#detalleTableBody');
                            detalleTableBody.empty();

                            response.forEach(function(compra) {
                                var row = `
                                    <tr>
                                        <td>${compra.idCompra}</td>
                                        <td><img src="${compra.imagen}" alt="Imagen Producto" style="max-width: 100px; max-height: 100px;"></td>
                                        <td>${compra.producto}</td>
                                        <td>${compra.valorProducto}</td>
                                        <td>${compra.cantProducto}</td>
                                        <td>${compra.totalCompra}</td>
                                    </tr>
                                `;
                                detalleTableBody.append(row);
                            });

                            $('#detalleModal').modal('show');
                        }
                    });
                }

                function descargarFactura(idFactura) {
                    window.location.href = '/loto/controller/controllerDownloadFactura.php?idFactura=' + idFactura;
                }
            });
        </script>
    </body>
</html>
