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
                    url: '/loto/controller/controllerGetVentas.php',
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
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error al cargar las facturas.');
                    }
                });
            }

            function cargarDetalleFactura(idFactura) {
                $.ajax({
                    url: '/loto/controller/controllerGetDetalleVenta.php',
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
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error al cargar el detalle de la factura.');
                    }
                });
            }

            function cargarProductos() {
                $.ajax({
                    url: '/loto/controller/controllerGetProducto.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var productos = response.data;
                            var productoSelect = $('#producto');
                            productoSelect.empty();

                            productos.forEach(function(producto) {
                                var option = `<option value="${producto.idProducto}" data-precio="${producto.valorProducto}">${producto.producto} - $${producto.valorProducto}</option>`;
                                productoSelect.append(option);
                            });
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error al cargar los productos.');
                    }
                });
            }

            cargarProductos();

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
                        <button type="button" class="btn btn-danger eliminar-producto" data-id="${productoId}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;

                $('#productosSeleccionados').append(productoHtml);

                actualizarTotalVenta();
            }

            $('#productosSeleccionados').on('click', '.eliminar-producto', function() {
                $(this).parent('.producto-seleccionado').remove();
                actualizarTotalVenta();
            });

            function actualizarTotalVenta() {
                var total = 0;
                $('.producto-seleccionado').each(function() {
                    var precio = parseFloat($(this).find('.producto-precio').val());
                    var cantidad = parseInt($(this).find('.producto-cantidad').val());
                    total += precio * cantidad;
                });

                $('#totalVenta').text(total.toFixed(2));
            }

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
                
                console.log(productosSeleccionados);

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
                            cargarFacturas();
                        } else {
                            alert('Error al registrar la venta: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('Error de comunicación con el servidor.');
                    }
                });
            }
        });
    </script>
</body>
</html>
