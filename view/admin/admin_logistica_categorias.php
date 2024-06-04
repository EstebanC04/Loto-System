<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include '../include/header_admin_logistica.php'; ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
    </head>
    <body>
    <div class="container">
           <div class="row">
               <div class="col-md-12">
                   <h2>Categorías</h2>
                   <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalInsertCategoria">Crear Nueva Categoría</button>
                   <table id="tablaCategorias" class="table">
                       <thead>
                           <tr>
                               <th>ID</th>
                               <th>Categoría</th>
                               <th>Imagen</th>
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
           <!-- Contenido del modal -->
       </div>

       <!-- Modal para editar categoría -->
       <div class="modal fade" id="modalEditCategoria" tabindex="-1" role="dialog" aria-labelledby="modalEditCategoriaLabel" aria-hidden="true">
           <!-- Contenido del modal -->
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
                       { "data": "imagen" },
                       { "data": "idEstado" },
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
                   // Aquí puedes cargar los datos de la categoría en el modal de edición
                   // Puedes hacer una petición AJAX para obtener los datos del servidor
                   // Luego, cargas los datos en el modal
               });
           });
       </script>
   </body>
</html>
