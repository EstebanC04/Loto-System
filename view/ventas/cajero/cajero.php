<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../../include/header_cajero.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 130px;
        }
        .modal-footer .btn {
            margin-left: 10px;
        }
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
        .producto-seleccionado {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            align-items: center;
        }
        .producto-seleccionado input {
            width: 70px;
        }
        .total-venta {
            font-weight: bold;
        }
        .eliminar-producto {
            color: #dc3545;
            cursor: pointer;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mis Ventas</h2>
        <div class="button-container">
            <button id="btnRegistrarVenta" class="btn btn-success" data-toggle="modal" data-target="#registroVentaModal">Registrar Venta</button>
        </div>
        <table id="ventasTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Venta</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Aquí se llenarán las ventas de manera dinámica -->
            </tbody>
        </table>
    </div>

    <!-- Modal para Detalle de Venta -->
    <div class="modal fade" id="detalleVentaModal" tabindex="-1" role="dialog" aria-labelledby="detalleVentaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalleVentaModalLabel">Detalle de Venta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table id="detalleVentaTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID Producto</th>
                                <th>Nombre Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Aquí se llenarán los detalles de la venta -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Registrar Venta -->
    <div class="modal fade" id="registroVentaModal" tabindex="-1" role="dialog" aria-labelledby="registroVentaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registroVentaModalLabel">Registrar Venta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formRegistrarVenta">
                        <div class="form-group">
                            <label for="producto">Productos</label>
                            <select class="form-control" id="producto">
                                <!-- Opciones dinámicas de productos -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control" id="cantidad" min="1" value="1">
                        </div>
                        <button type="button" class="btn btn-primary" id="agregarProducto">Agregar Producto</button>
                    </form>
                    <h3>Productos Seleccionados</h3>
                    <div id="productosSeleccionados"></div>
                    <h3 class="total-venta">Total: $<span id="totalVenta">0.00</span></h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success" id="guardarVenta">Guardar Venta</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('#ventasTable').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false
            });

            cargarVentas();
            cargarProductos();

            function cargarVentas() {
                $.ajax({
                    url: '/loto/controller/controllerGetVentas.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var ventas = response.data;
                            var ventasTableBody = $('#ventasTable tbody');
                            ventasTableBody.empty();

                            ventas.forEach(function(venta) {
                                var row = `
                                    <tr>
                                        <td>${venta.idCompra}</td>
                                        <td>${venta.fechaCompra}</td>
                                        <td>${venta.Valor_Producto}</td>
                                        <td>
                                            <button class="btn btn-primary ver-detalle" data-id="${venta.idCompra}" data-toggle="modal" data-target="#detalleVentaModal">Ver Detalle</button>
                                        </td>
                                    </tr>
                                `;
                                ventasTableBody.append(row);
                            });

                            $('.ver-detalle').click(function() {
                                var idVenta = $(this).data('id');
                                cargarDetalleVenta(idVenta);
                            });
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }

            function cargarDetalleVenta(idVenta) {
                $.ajax({
                    url: '/loto/controller/controllerGetDetalleVenta.php',
                    method: 'GET',
                    data: { idVenta: idVenta },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var detalles = response.data;
                            var detallesBody = $('#detalleVentaTable tbody');
                            detallesBody.empty();

                            detalles.forEach(function(detalle) {
                                var row = `
                                    <tr>
                                        <td>${detalle.idProducto}</td>
                                        <td>${detalle.nombreProducto}</td>
                                        <td>${detalle.cantidad}</td>
                                        <td>${detalle.precioUnitario}</td>
                                    </tr>
                                `;
                                detallesBody.append(row);
                            });

                            $('#detalleVentaModal').modal('show');
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }

            function cargarProductos() {
                $.ajax({
                    url: '/loto/controller/controllerGetProductos.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var productos = response.data;
                            var productoSelect = $('#producto');
                            productoSelect.empty();

                            productos.forEach(function(producto) {
                                var option = `<option value="${producto.idProducto}" data-precio="${producto.valorProducto}">${producto.nombreProducto}</option>`;
                                productoSelect.append(option);
                            });
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }

            $('#agregarProducto').click(function() {
                var productoId = $('#producto').val();
                var productoNombre = $('#producto option:selected').text();
                var precioUnitario = parseFloat($('#producto option:selected').data('precio'));
                var cantidad = parseInt($('#cantidad').val());

                agregarProductoSeleccionado(productoId, productoNombre, precioUnitario, cantidad);
            });

            function agregarProductoSeleccionado(productoId, productoNombre, precioUnitario, cantidad) {
                var totalProducto = precioUnitario * cantidad;

                var productoHtml = `
                    <div class="producto-seleccionado">
                        <span>${productoNombre} - Cantidad: ${cantidad} - Total: $${totalProducto.toFixed(2)}</span>
                        <input type="hidden" class="producto-id" value="${productoId}">
                        <input type="hidden" class="producto-precio" value="${precioUnitario}">
                        <input type="hidden" class="producto-cantidad" value="${cantidad}">
                        <span class="eliminar-producto" data-id="${productoId}">&times;</span>
                    </div>
                `;

                $('#productosSeleccionados').append(productoHtml);

                // Calcular y actualizar el total de la venta
                actualizarTotalVenta();
            }

            function actualizarTotalVenta() {
                var total = 0;
                $('.producto-seleccionado').each(function() {
                    var precio = parseFloat($(this).find('.producto-precio').val());
                    var cantidad = parseInt($(this).find('.producto-cantidad').val());
                    total += precio * cantidad;
                });

                $('#totalVenta').text(total.toFixed(2));
            }

            $('#productosSeleccionados').on('click', '.eliminar-producto', function() {
                $(this).parent('.producto-seleccionado').remove();
                actualizarTotalVenta();
            });

            $('#guardarVenta').click(function() {
                var productosSeleccionados = [];

                $('.producto-seleccionado').each(function() {
                    var productoId = $(this).find('.producto-id').val();
                    var cantidad = $(this).find('.producto-cantidad').val();
                    var precioUnitario = $(this).find('.producto-precio').val();
                    productosSeleccionados.push({
                        id: productoId,
                        cantidad: cantidad,
                        precioUnitario: precioUnitario
                    });
                });

                guardarVenta(productosSeleccionados);
            });

            function guardarVenta(productosSeleccionados) {
                $.ajax({
                    url: '/loto/controller/controllerRegistrarVenta.php',
                    method: 'POST',
                    data: { productos: productosSeleccionados },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('Venta registrada con éxito');
                            $('#registroVentaModal').modal('hide');
                            cargarVentas();
                        } else {
                            alert('Error al registrar la venta');
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
