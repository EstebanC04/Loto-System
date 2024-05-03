<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include 'view/include/header_index_log.php'; ?>
    </head>
    <body>
        <div class="update-message" id="mensaje-error" style="display: none;"></div>
        <div class ="container-sesion" >
            <h2 class="text-center mt-5 mb-4">Iniciar Sesión</h2>
            <form action="controller/controllerSesion.php" method="post">
                <?php
                    include 'model/conexion.php';
                    include 'model/entities/TipoUsuario.php';
                    ?>
                <div class="form-group">
                    <label for="usuario">Usuario:</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" required>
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
                    <a href="#">Registrarse</a>
                    <a href="#">¿Olvidó su contraseña?</a>
                </div>
            </form>
        </div>
        
        
        
        
    </body>
    </html>
