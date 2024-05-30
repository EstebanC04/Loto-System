<!DOCTYPE html>
<html lang="es">
<head>
    <?php include '../../include/header_cliente.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .h1 {
            margin-top: 60px;
        }
        .container {
            width: 70%;
            max-width: 400px;
            margin: 0 auto;
            margin-top: 50px;
        }
        .form-group {
            position: relative;
        }
        .form-group .edit-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        
        /* Estilos para los botones del formulario de actualización del cliente */
        #perfilForm button {
            margin-top: 10px;
            background-color: #57b572; /* Color verde */
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        #perfilForm button:hover {
            border: 2px solid #57b572;
            background-color: white; /* Fondo blanco */
            color: #57b572; /* Letras verdes */
        }
        
        #contrasenaForm button {
            margin-top: 10px;
            background-color: #57b572; /* Color verde */
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        #contrasenaForm button:hover {
            border: 2px solid #57b572;
            background-color: white; /* Fondo blanco */
            color: #57b572; /* Letras verdes */
        }
        
        /* Estilos para los botones de los modales */
        .modal-footer button {
            margin-top: 10px;
            background-color: #57b572; /* Color verde */
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .modal-footer button:hover {
            border: 2px solid #57b572;
            background-color: white; /* Fondo blanco */
            color: #57b572; /* Letras verdes */
        }

        /* Ajustes para el modal de dirección */
        #direccionModal .modal-dialog {
            max-width: 600px;
        }
        #direccionModal .modal-body {
            max-height: 80vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <h1>Mi Perfil</h1>
    <div class="container">
        <h2>Mi Perfil</h2>
        <form id="perfilForm">
            <div class="form-group">
                <label for="docPersona">Documento:</label>
                <input type="text" id="docPersona" class="form-control" value="<?php echo $datosCliente['docPersona']; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="nombreCompleto">Nombre Completo:</label>
                <input type="text" id="nombreCompleto" class="form-control" value="<?php echo $nombreCompleto; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" class="form-control" value="<?php echo $datosCliente['usuario']; ?>">
                <span class="edit-icon"><i class="fa fa-pencil"></i></span>
            </div>
            <div class="form-group">
                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" class="form-control" value="<?php echo $datosCliente['correo']; ?>">
                <span class="edit-icon"><i class="fa fa-pencil"></i></span>
            </div>
            <div class="form-group">
                <label for="celular">Celular:</label>
                <input type="text" id="celular" name="celular" class="form-control" value="<?php echo $datosCliente['celular']; ?>">
                <span class="edit-icon"><i class="fa fa-pencil"></i></span>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección:</label>
                <div style="position: relative;">
                    <input type="text" id="direccion" class="form-control" value="<?php echo $direccionCompleta; ?>" disabled>
                    <span class="edit-icon" data-toggle="modal" data-target="#direccionModal" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                        <i class="fa fa-pencil"></i>
                    </span>
                </div>
            </div>
            <div class="form-group">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#contrasenaModal">Cambiar Contraseña</button>
         <!--  <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#direccionModal" style="margin-left: 10px;">Editar Dirección</button>-->
            </div>
            <button type="submit" class="btn btn-success">Guardar Cambios</button>
        </form>
    </div>
    <!-- Modal para cambiar contraseña -->
    <div class="modal fade" id="contrasenaModal" tabindex="-1" role="dialog" aria-labelledby="contrasenaModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contrasenaModalLabel">Cambiar Contraseña</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="contrasenaForm">
                        <div class="form-group">
                            <label for="contrasenaActual">Contraseña Actual:</label>
                            <input type="password" id="contrasenaActual" name="contrasenaActual" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="nuevaContrasena">Nueva Contraseña:</label>
                            <input type="password" id="nuevaContrasena" name="nuevaContrasena" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="confirmarContrasena">Confirmar Nueva Contraseña:</label>
                            <input type="password" id="confirmarContrasena" name="confirmarContrasena" class="form-control">
                        </div>
                        <div id="error-message" class="alert alert-danger d-none"></div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para editar dirección -->
    <div class="modal fade" id="direccionModal" tabindex="-1" role="dialog" aria-labelledby="direccionModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="direccionModalLabel">Editar Dirección</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="direccionForm">
                        <div class="form-group">
                            <label for="tipoVia">Tipo de Vía Principal:</label>
                            <select class="form-control" id="tipoVia" name="tipoVia">
                                <option value="">Seleccione...</option>
                                <?php 
                                    $tiposViaPcpal = TipoVia::getAllTiposVia($conn);
                                    foreach ($tiposViaPcpal as $tipoVia): ?>
                                    <option value="<?php echo $tipoVia['idTipoVia']; ?>"><?php echo $tipoVia['tipoVia']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="numeroViaPrincipal">Número de Vía Principal:</label>
                            <input type="text" class="form-control" id="numeroViaPrincipal" name="numeroViaPrincipal" required>
                        </div>
                        <div class="form-group">
                            <label for="tipoViaSecundaria">Tipo de Vía Secundaria:</label>
                            <select class="form-control" id="tipoViaSecundaria" name="tipoViaSecundaria">
                                <option value="">Seleccione...</option>
                                <?php
                                $tiposViaSec = TipoVia::getAllTiposVia($conn);
                                foreach ($tiposViaSec as $tipoVia): ?>
                                    <option value="<?php echo $tipoVia['idTipoVia']; ?>"><?php echo $tipoVia['tipoVia']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="numeroViaSecundaria">Número de Vía Secundaria:</label>
                            <input type="text" class="form-control" id="numeroViaSecundaria" name="numeroViaSecundaria" required>
                        </div>
                        <div class="form-group">
                            <label for="adicional">Adicional:</label>
                            <input type="text" class="form-control" id="adicional" name="adicional">
                        </div>
                        <div id="direccion-error-message" class="alert alert-danger d-none"></div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
