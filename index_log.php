<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include 'view/include/header_index_log.php'; ?>
    </head>
    <body>
        <!-- Inicio de sesion -->
        <div class="update-message" id="mensaje-error" style="display: none;"></div>
        <div class ="container-sesion" >
            <h2 class="text-center mt-5 mb-4">Iniciar Sesión</h2>
            <form action="controller/controllerSesion.php" method="post">
                <?php
                    include 'model/conexion.php';
                    include 'model/entities/TipoUsuario.php';
                    ?>
                <div class="form-group">
                    <label for="usuarioInicio">Usuario:</label>
                    <input type="text" class="form-control" id="usuarioInicio" name="usuario" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                </div>
                <div class="form-group">
                    <label for="recordar">Tipo de Usuario:</label>
                    <select class="form-control" id="recordar" name="recordar">
                        <option value="">Seleccione...</option>                    
                        <?php
                        $tiposUsuario = TipoUsuario::getAllTiposUsuario($conn);
                        foreach ($tiposUsuario as $tipoUsuario) {
                            echo "<option value='" . $tipoUsuario['idTipoUsuario'] . "'>" . $tipoUsuario['tipoUsuario'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                <div class="form-group">
                    <a href="#" data-toggle="modal" data-target="#registerModal">Registrarse</a>
                    <a href="#">¿Olvidó su contraseña?</a>
                </div>
            </form>
        </div>      
        <!-- Modal para Registro -->
        <?php
            include 'model/entities/Barrio.php';
            include 'model/entities/Ciudad.php';
            include 'model/entities/Cliente.php';
            include 'model/entities/Complemento.php';
            include 'model/entities/Direccion.php';
            include 'model/entities/Genero.php';
            include 'model/entities/Persona.php';
            include 'model/entities/TipoDoc.php';
            include 'model/entities/TipoPersona.php';
            include 'model/entities/TipoVia.php';
            include 'model/entities/Usuario.php';                    
       ?>
        <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="registerModalLabel">Registro de Cliente</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario de registro -->
                        <form id="registroForm" action="controller/controllerRegistroCliente.php" method="post">
                            <div class="registration-container">
                                <!-- Información básica -->
                                <div id="step1">
                                    <h4>Información básica</h4>
                                    <div class="form-group">
                                        <label for="tipoDoc">Tipo Documento:</label>
                                        <select class="form-control" id="tipoDoc" name="tipoDoc">
                                            <option value="">Seleccione...</option>                    
                                                <?php
                                                $tiposDoc = TipoDoc::getAllTiposDoc($conn);
                                                foreach ($tiposDoc as $tipoDoc) {
                                                    echo "<option value='" . $tipoDoc['idTipoDoc'] . "'>" . $tipoDoc['tipoDoc'] . "</option>";
                                                }
                                                ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="numeroDocumento">Número de Documento:</label>
                                        <input type="text" class="form-control" id="numeroDocumento" name="numeroDocumento" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="nombre">Nombre:</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="apellido">Apellido:</label>
                                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="genero">Género:</label>
                                        <select class="form-control" id="genero" name="genero">
                                            <option value="">Seleccione...</option>                    
                                                <?php
                                                $generos = Genero::getAllGeneros($conn);
                                                foreach ($generos as $genero) {
                                                    echo "<option value='" .  $genero['idGenero'] . "'>" . $genero['genero'] . "</option>";
                                                }
                                                ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="tipoPersona">Tipo de Persona:</label>
                                        <select class="form-control" id="tipoPersona" name="tipoPersona">
                                            <option value="">Seleccione...</option>
                                            <?php 
                                                $tiposPersona = TipoPersona::getAllTiposPersona($conn);
                                                foreach ($tiposPersona as $tipoPersona): ?>
                                                <option value="<?php echo $tipoPersona['idTipoPersona']; ?>"><?php echo $tipoPersona['tipoPersona']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Correo Electrónico:</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="celular">Celular:</label>
                                        <input type="text" class="form-control" id="celular" name="celular" required>
                                    </div>
                                    <button type="button" onclick="proceedToStep(2)" class="btn btn-primary">Siguiente</button>
                                </div>

                                <!-- Dirección -->
                                <div id="step2" style="display: none;">
                                    <h4>Dirección</h4>
                                    <div class="form-group">
                                        <label for="tipoVia">Tipo de Vía Principal:</label>
                                        <select class="form-control" id="tipoVia" name="tipoVia">
                                            <option value="">Seleccione...</option>
                                            <?php 
                                                $tiposViaPcpal = TipoVia::getAllTiposVia($conn) ;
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
                                        <label for="numeroCasa">Número de Casa:</label>
                                        <input type="text" class="form-control" id="numeroCasa" name="numeroCasa" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="complemento">Complemento:</label>
                                        <select class="form-control" id="complemento" name="complemento">
                                            <option value="">Seleccione...</option>
                                            <?php 
                                                $complementos = Complemento::getAllComplementos($conn);
                                                foreach ($complementos as $complemento): ?>
                                                <option value="<?php echo $complemento['idComplemento']; ?>"><?php echo $complemento['complemento']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="ciudad">Ciudad:</label>
                                        <select class="form-control" id="ciudad" name="ciudad">
                                            <option value="">Seleccione...</option>
                                            <?php 
                                                $ciudades = Ciudad::getAllCiudades($conn) ;
                                                foreach ($ciudades as $ciudad): ?>
                                                <option value="<?php echo $ciudad['idCiudad']; ?>"><?php echo $ciudad['ciudad']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="barrio">Barrio:</label>
                                        <select class="form-control" id="barrio" name="barrio">
                                            <option value="">Seleccione...</option>
                                            <?php 
                                                $barrios = Barrio::getAllBarrios($conn) ;
                                                foreach ($barrios as $barrio): ?>
                                                <option value="<?php echo $barrio['idBarrio']; ?>"><?php echo $barrio['barrio']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="button" onclick="goBackToStep(1)" class="btn btn-secondary">Anterior</button>
                                    <button type="button" onclick="proceedToStep(3)" class="btn btn-primary">Siguiente</button>
                                </div>
                                <!-- Información de inicio de sesión -->
                                <div id="step3" style="display: none;">
                                     <h4>Información de inicio de sesión</h4>
                                    <div class="form-group">
                                        <label for="usuarioRegistro">Usuario:</label>
                                        <input type="text" class="form-control" id="usuarioRegistro" name="usuario" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Contraseña:</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="confirmPassword">Confirmar Contraseña:</label>
                                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                                    </div>
                                    <button type="button" onclick="goBackToStep(2)" class="btn btn-secondary">Anterior</button>
                                    <button type="submit" class="btn btn-primary">Registrarse</button>
                                    <div id="formMessage" class="mt-2 error-message"></div>
                                    <div id="formSuccessMessage" class="mt-2 success-message"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>            
    </body>
</html>
