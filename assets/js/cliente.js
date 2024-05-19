//----------------
//LOAD
//----------------
document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM cargado");
    var loader = document.getElementById("loader-wrapper");
    setTimeout(function() {
        loader.style.display = "none";
    }, 400);
});

//----------------
//SIDEBAR
//----------------
function openNav() {
    $("#mySidenav").css("width", "250px");
    $(".nav-left").css("margin-left", "250px");
}

function closeNav() {
    $("#mySidenav").css("width", "0");
    $(".nav-left").css("margin-left", "0");
}

//----------------
//funciones de búsqueda
//----------------

$(document).ready(function() {
    // Función para cargar productos según los filtros
function loadProducts() {
    var search = $('#search-bar').val();
    var category = $('#filter-category').val();
    var price = $('#filter-price').val();
    var sortOption = $('#sort-options').val(); // Obtener la opción de orden

    $.ajax({
        url: '/loto/controller/controllerCliente.php', // Cambiar la URL para que apunte al archivo cliente.php
        type: 'GET',
        data: { 
            action: 'getFilteredProducts',
            search: search,
            category: category,
            price: price,
            sortOption: sortOption // Incluir la opción de orden en los datos enviados
        },
        dataType: 'json',
        success: function(response) {
            // Verificar si la respuesta es un array
            if (Array.isArray(response)) {
                // Limpiar el contenedor de productos
                $('#product-catalog').empty();
                if (response.length > 0) {
                    // Si hay productos, agregarlos al contenedor
                    $.each(response, function(index, producto) {
                        var card = '<div class="col-md-4 mb-4">';
                        card += '<div class="card card-product">';
                        card += '<img src="' + producto.imagen + '" alt="' + producto.producto + '" class="card-img-top">';
                        card += '<div class="card-body">';
                        card += '<h5 class="card-title">' + producto.producto + '</h5>';
                        card += '<p class="card-text">Precio: $' + producto.valorProducto + ' por unidad</p>';
                        card += '<p class="card-text">Cantidad: ' + producto.cantProducto + '</p>';
                        card += '<a href="/loto/index_log.php" class="btn btn-primary">Comprar</a>';
                        card += '</div></div></div>';
                        $('#product-catalog').append(card);
                    });
                } else {
                    // Si no hay productos, mostrar un mensaje
                    $('#product-catalog').html('<p class="text-center">No se encontraron productos.</p>');
                }
            } else {
                console.error('La respuesta no es un array válido:', response);
            }
        },
        error: function(xhr, status, error) {
            // Manejar errores de la solicitud
            console.error(xhr.responseText);
        }
    });
}

    // Cargar productos al iniciar la página
    loadProducts();

    // Cargar productos cuando se realice una acción de filtrado
    $('#search-bar, #filter-category, #filter-price, #sort-options').on('change keyup', function() {
        loadProducts();
    });
});
