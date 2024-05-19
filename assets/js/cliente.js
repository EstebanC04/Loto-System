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
        var search = $('#search-bar').val(); // Corregido: uso de #search-bar en lugar de #search
        var category = $('#filter-category').val(); // Corregido: uso de #filter-category en lugar de #category
        var price = $('#filter-price').val(); // Corregido: uso de #filter-price en lugar de #price

        $.ajax({
            url: '/loto/controller/controllerProductos.php',
            type: 'GET',
            data: { 
                action: 'getFilteredProducts',
                search: search,
                category: category,
                price: price
            },
            dataType: 'json',
            success: function(response) {
                // Limpiar el contenedor de productos
                $('#product-catalog').empty(); // Corregido: uso de #product-catalog en lugar de #productos-container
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
                        $('#product-catalog').append(card); // Corregido: uso de #product-catalog en lugar de #productos-container
                    });
                } else {
                    // Si no hay productos, mostrar un mensaje
                    $('#product-catalog').html('<p class="text-center">No se encontraron productos.</p>'); // Corregido: uso de #product-catalog en lugar de #productos-container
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
