<!DOCTYPE html>
<html lang="es">
<head>
    <?php include '../include/header_admin.php'; ?>
    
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
<<<<<<< HEAD
      <?php
        // put your code here
      ?>
    </body>
=======

    
    <div class="container"> 
    <!-- Agregar Botón para Abrir Modal -->
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#registroUsuarioModal">
        Registrar Usuario
    </button>

     
    <!-- Datatable para mostrar usuarios -->
    <table id="usuariosTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>Rol</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Estado</th>
                <th>Fecha de Creación</th>
                <th>Fecha de Actualización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include_once '../../model/conexion.php';
            include_once '../../model/entities/Usuario.php';
            $usuarios = Usuario::getAll($conn);
            foreach ($usuarios as $usuario) {
                if ($usuario['idRol'] != 4) { // No mostrar usuarios con idRol 4
                    echo "<tr>
                        <td>{$usuario['primNombre']} {$usuario['primApellido']}</td>
                        <td>{$usuario['nombreRol']}</td>
                        <td>{$usuario['correo']}</td>
                        <td>{$usuario['celular']}</td>
                        <td>{$usuario['idEstado']}</td>
                        <td>{$usuario['fechaCreacion']}</td>
                        <td>{$usuario['fechaModificacion']}</td>
                        <td>
                            <button class='btn btn-warning btnEdit' data-id='{$usuario['idPersona']}'>Editar</button>
                            <button class='btn btn-danger btnDelete' data-id='{$usuario['idPersona']}'>Eliminar</button>
                        </td>
                    </tr>";
                }
            }
            ?>
        </tbody>
    </table>
    </div>
    <!-- Modal de Edición de Usuario -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="editarUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarUsuarioModalLabel">Editar Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editarUsuarioForm">
                        <!-- Campos para editar usuario, similares a los de registro -->
                        <!-- Aquí deberás cargar los datos del usuario a editar mediante AJAX -->
                        <div class="form-group">
                            <label for="editPrimNombre">Primer Nombre</label>
                            <input type="text" class="form-control" id="editPrimNombre" name="primNombre" required>
                        </div>
                        <div class="form-group">
                            <label for="editSecNombre">Segundo Nombre</label>
                            <input type="text" class="form-control" id="editSecNombre" name="secNombre">
                        </div>
                        <div class="form-group">
                            <label for="editPrimApellido">Primer Apellido</label>
                            <input type="text" class="form-control" id="editPrimApellido" name="primApellido" required>
                        </div>
                        <div class="form-group">
                            <label for="editSecApellido">Segundo Apellido</label>
                            <input type="text" class="form-control" id="editSecApellido" name="secApellido">
                        </div>
                        <div class="form-group">
                            <label for="editCelular">Celular</label>
                            <input type="text" class="form-control" id="editCelular" name="celular" required>
                        </div>
                        <div class="form-group">
                            <label for="editCorreo">Correo</label>
                            <input type="email" class="form-control" id="editCorreo" name="correo" required>
                        </div>
                        <div class="form-group">
                            <label for="editUsuario">Usuario</label>
                            <input type="text" class="form-control" id="editUsuario" name="usuario" required>
                        </div>
                        <div class="form-group">
                            <label for="editContrasena">Contraseña</label>
                            <input type="password" class="form-control" id="editContrasena" name="contrasena">
                        </div>
                        <div class="form-group">
                            <label for="editIdRol">Rol</label>
                            <select class="form-control" id="editIdRol" name="idRol" required>
                                <!-- Rellenar los roles mediante PHP -->
                                <?php
                                    $roles = Rol::getAllRoles($conn);
                                    foreach ($roles as $rol) {
                                        echo "<option value='{$rol['idRol']}'>{$rol['rol']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

       <!-- Modal de Registro de Usuario -->
    <div class="modal fade" id="registroUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="registroUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registroUsuarioModalLabel">Registrar Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="registroUsuarioForm">
                        <!-- Campos del formulario de persona -->
                        <div class="form-group">
                            <label for="primNombre">Primer Nombre</label>
                            <input type="text" class="form-control" id="primNombre" name="primNombre" required>
                        </div>
                        <div class="form-group">
                            <label for="secNombre">Segundo Nombre</label>
                            <input type="text" class="form-control" id="secNombre" name="secNombre">
                        </div>
                        <div class="form-group">
                            <label for="primApellido">Primer Apellido</label>
                            <input type="text" class="form-control" id="primApellido" name="primApellido" required>
                        </div>
                        <div class="form-group">
                            <label for="secApellido">Segundo Apellido</label>
                            <input type="text" class="form-control" id="secApellido" name="secApellido">
                        </div>
                        <div class="form-group">
                            <label for="celular">Celular</label>
                            <input type="text" class="form-control" id="celular" name="celular" required>
                        </div>
                        <!-- Otros campos de la tabla persona -->
                        
                        <!-- Campos del formulario de usuario -->
                        <div class="form-group">
                            <label for="correo">Correo</label>
                            <input type="email" class="form-control" id="correo" name="correo" required>
                        </div>
                        <div class="form-group">
                            <label for="usuario">Usuario</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" required>
                        </div>
                        <div class="form-group">
                            <label for="contrasena">Contraseña</label>
                            <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                        </div>
                        <div class="form-group">
                            <label for="idRol">Rol</label>
                            <select class="form-control" id="idRol" name="idRol" required>
                                <?php
                                    include_once '../../model/entities/Rol.php';
                                    $roles = Rol::getAllRoles($conn);
                                    foreach ($roles as $rol) {
                                        echo "<option value='{$rol['idRol']}'>{$rol['rol']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Registrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
<<<<<<< HEAD
=======
    <!-- Datatable para mostrar usuarios -->
    <div class="container">
        <h2>Lista de usuarios</h2>
            <table id="usuariosTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Rol</th>
                        <th>Correo</th>
                        <th>Celular</th>
                        <th>Estado</th>
                        <th>Fecha de Creación</th>
                        <th>Fecha de Actualización</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include_once '../../model/entities/Usuario.php';
                    $usuarios = Usuario::getAll($conn);
                    foreach ($usuarios as $usuario) {
                        if ($usuario['idRol'] != 4) { // No mostrar usuarios con idRol 4
                            echo "<tr>
                                <td>{$usuario['nombre']}</td>
                                <td>{$usuario['rol']}</td>
                                <td>{$usuario['correo']}</td>
                                <td>{$usuario['celular']}</td>
                                <td>{$usuario['estado']}</td>
                                <td>{$usuario['fechaCreacion']}</td>
                                <td>{$usuario['fechaModificacion']}</td>
                                <td>
                                    <button class='btn btn-info' data-id='{$usuario['idPersona']}'>Editar</button>
                                </td>
                            </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
    <!-- Modal de Edición de Usuario -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="editarUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarUsuarioModalLabel">Editar Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editarUsuarioForm">
                        <!-- Campos para editar usuario, similares a los de registro -->
                        <!-- Aquí deberás cargar los datos del usuario a editar mediante AJAX -->
                        <div class="form-group">
                            <label for="editPrimNombre">Primer Nombre</label>
                            <input type="text" class="form-control" id="editPrimNombre" name="primNombre" required>
                        </div>
                        <div class="form-group">
                            <label for="editSecNombre">Segundo Nombre</label>
                            <input type="text" class="form-control" id="editSecNombre" name="secNombre">
                        </div>
                        <div class="form-group">
                            <label for="editPrimApellido">Primer Apellido</label>
                            <input type="text" class="form-control" id="editPrimApellido" name="primApellido" required>
                        </div>
                        <div class="form-group">
                            <label for="editSecApellido">Segundo Apellido</label>
                            <input type="text" class="form-control" id="editSecApellido" name="secApellido">
                        </div>
                        <div class="form-group">
                            <label for="editCelular">Celular</label>
                            <input type="text" class="form-control" id="editCelular" name="celular" required>
                        </div>
                        <div class="form-group">
                            <label for="editCorreo">Correo</label>
                            <input type="email" class="form-control" id="editCorreo" name="correo" required>
                        </div>
                        <div class="form-group">
                            <label for="editUsuario">Usuario</label>
                            <input type="text" class="form-control" id="editUsuario" name="usuario" required>
                        </div>
                        <div class="form-group">
                            <label for="editContrasena">Contraseña</label>
                            <input type="password" class="form-control" id="editContrasena" name="contrasena">
                        </div>
                        <div class="form-group">
                            <label for="editIdRol">Rol</label>
                            <select class="form-control" id="editIdRol" name="idRol" required>
                                <!-- Rellenar los roles mediante PHP -->
                                <?php
                                    $roles = Rol::getAllRoles($conn);
                                    foreach ($roles as $rol) {
                                        echo "<option value='{$rol['idRol']}'>{$rol['rol']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

>>>>>>> Edwin
    <script>
        // Manejar la edición del formulario
        $('#usuariosTable').on('click', '.btnEdit', function() {
            var idPersona = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: '../../controllerGetUsuario.php',
                data: { idPersona: idPersona },
                success: function(response) {
                    var usuario = JSON.parse(response);
                    $('#editPrimNombre').val(usuario.primNombre);
                    $('#editSecNombre').val(usuario.secNombre);
                    $('#editPrimApellido').val(usuario.primApellido);
                    $('#editSecApellido').val(usuario.secApellido);
                    $('#editCelular').val(usuario.celular);
                    $('#editCorreo').val(usuario.correo);
                    $('#editUsuario').val(usuario.usuario);
                    $('#editIdRol').val(usuario.idRol);
                    $('#editarUsuarioModal').modal('show');
                },
                error: function() {
                    alert('Error al obtener datos del usuario');
                }
            });
        });

        // Manejar el envío del formulario de edición
        $('#editarUsuarioForm').on('submit', function(event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../../controllerEditarUsuario.php',
                data: formData,
                success: function(response) {
                    alert('Usuario editado exitosamente');
                    location.reload();
                },
                error: function() {
                    alert('Error al editar el usuario');
                }
            });
        });

        // Manejar eliminación del usuario
        $('#usuariosTable').on('click', '.btnDelete', function() {
            var idPersona = $(this).data('id');
            if (confirm('¿Estás seguro de que deseas eliminar este usuario?')) {
                $.ajax({
                    type: 'POST',
                    url: '../../controllerEliminarUsuario.php',
                    data: { idPersona: idPersona },
                    success: function(response) {
                        alert('Usuario eliminado exitosamente');
                        location.reload();
                    },
                    error: function() {
                        alert('Error al eliminar el usuario');
                    }
                });
            }
        });
        
        // Manejar el envío del formulario
        $('#registroUsuarioForm').on('submit', function(event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../../controllerRegistrarUsuariosAdmin.php',
                data: formData,
                success: function(response) {
                    alert('Usuario registrado exitosamente');
                    location.reload();
                },
                error: function() {
                    alert('Error al registrar el usuario');
                }
            });
        });
        
        // Initialize DataTable
        $(document).ready(function() {
            $('#usuariosTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json"
                }
            });
        });
    </script>
  
</body>
>>>>>>> c7c8bfaa15479a8df65b432c291f106db5d674f4
</html>
