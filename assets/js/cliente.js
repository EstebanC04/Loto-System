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
                         card += '<button class="btn btn-primary agregarCarrito" data-idproducto="' + producto.id + '" data-nombre="' + producto.producto + '" data-precio="' + producto.valorProducto + '" data-imagen="' + producto.imagen + '">Agregar al Carrito</button>';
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


// -----------------------
// Carrito
// -----------------------

// Mostrar el modal del carrito al hacer clic en el icono del carrito
$('#cart-icon').click(function() {
    $('#carritoModal').show();
});

// Cerrar el modal del carrito al hacer clic en cualquier lugar fuera de él
$(document).click(function(event) {
    if (!$(event.target).closest('#carritoModal').length && !$(event.target).is('#cart-icon')) {
        $('#carritoModal').hide();
    }
});




$(document).ready(function() {
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

        function agregarAlCarrito(productoId, nombre, imagen, precio) {
         $.ajax({
             url: '/loto/controller/controllerCarrito.php', // Cambiar la URL para que apunte al controlador de carrito
             method: 'POST',
             data: {
                 action: 'agregarProducto', // Acción para agregar producto al carrito
                 productoId: productoId,
                 cantidad: 1 // Por defecto, se agrega una unidad del producto
             },
             dataType: 'json',
             success: function(response) {
                 if (response.success) {
                     // Si la operación de agregar al carrito fue exitosa en el backend
                     // Actualizar el carrito local en el navegador
                     const productoExistente = carrito.find(p => p.id === productoId);
                     if (productoExistente) {
                         productoExistente.cantidad++;
                     } else {
                         carrito.push({
                             id: productoId,
                             nombre: nombre,
                             imagen: imagen,
                             precio: precio,
                             cantidad: 1
                         });
                     }
                     localStorage.setItem('carrito', JSON.stringify(carrito));
                     actualizarCarrito();
                     console.log("Producto agregado al carrito correctamente.");
                 } else {
                     console.error("Error al agregar producto al carrito:", response.message);
                 }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.error("Error en AJAX al agregar producto al carrito:", textStatus, errorThrown);
             }
         });
     }


    function formatoPrecio(precio) {
        return "$" + new Intl.NumberFormat('es-CO').format(precio);
    }

    function actualizarCarrito() {
    const contenedorCarrito = document.getElementById('cart-items');
    if (contenedorCarrito) {
        contenedorCarrito.innerHTML = '';
        let totalCarrito = 0;
        carrito.forEach(producto => {
            const subtotal = producto.precio * producto.cantidad;
            totalCarrito += subtotal;
            const tarjetaProducto = document.createElement('div');
            tarjetaProducto.classList.add('producto-carrito');
            tarjetaProducto.innerHTML = `
                <img src="${producto.imagen}" alt="${producto.nombre}">
                <div class="info-producto">
                    <p>${producto.nombre}</p>
                    <span>Precio unitario: ${formatoPrecio(producto.precio)}</span>
                    <span>Total: ${formatoPrecio(subtotal)}</span>
                    <div class="controles-cantidad">
                        <button onclick="disminuirCantidad(${producto.id})">-</button>
                        ${producto.cantidad}
                        <button onclick="aumentarCantidad(${producto.id})">+</button>
                    </div>
                </div>
                <button class="btn-eliminar" onclick="eliminarProducto(${producto.id})">X</button>
            `;
            contenedorCarrito.appendChild(tarjetaProducto);
        });
        const contador = document.getElementById('cart-count');
        contador.textContent = carrito.length;
        const totalElement = document.getElementById('cart-total-price');
        totalElement.textContent = `Total: ${formatoPrecio(totalCarrito)}`;
    } else {
        console.error('No se encontró el contenedor del carrito');
    }
}


    function aumentarCantidad(productoId) {
        const producto = carrito.find(p => p.id === productoId);
        producto.cantidad++;
        localStorage.setItem('carrito', JSON.stringify(carrito));
        actualizarCarrito();
    }

    function disminuirCantidad(productoId) {
        const producto = carrito.find(p => p.id === productoId);
        producto.cantidad--;
        if (producto.cantidad <= 0) {
            eliminarProducto(productoId);
        } else {
            localStorage.setItem('carrito', JSON.stringify(carrito));
            actualizarCarrito();
        }
    }

    function eliminarProducto(productoId) {
        carrito = carrito.filter(p => p.id !== productoId);
        localStorage.setItem('carrito', JSON.stringify(carrito));
        actualizarCarrito();
    }

    $(document).on('click', '.agregarCarrito', function(event) {
        event.stopPropagation();
        const productoId = $(this).data('idproducto');
        const nombre = $(this).data('nombre');
        const precio = $(this).data('precio');
        const imagen = $(this).data('imagen');

        agregarAlCarrito(productoId, nombre, imagen, precio);

        $.ajax({
            url: '/loto/controller/controllerCarrito.php', // Cambiar la URL para que apunte al controlador de carrito
            method: 'POST',
            data: {
                action: 'agregarAlCarrito',
                productoId: productoId
            },
            success: function(response) {
                console.log("Respuesta recibida:", response);
                actualizarCarrito();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log("Error en AJAX:", textStatus, errorThrown);
            }
        });
    });

    function loadProducts() {
        var search = $('#search-bar').val();
        var category = $('#filter-category').val();
        var price = $('#filter-price').val();
        var sortOption = $('#sort-options').val();

        $.ajax({
            url: '/loto/controller/controllerCliente.php',
            type: 'GET',
            data: { 
                action: 'getFilteredProducts',
                search: search,
                category: category,
                price: price,
                sortOption: sortOption
            },
            dataType: 'json',
            success: function(response) {
                if (Array.isArray(response)) {
                    $('#product-catalog').empty();
                    if (response.length > 0) {
                        $.each(response, function(index, producto) {
                            var card = '<div class="col-md-4 mb-4">';
                            card += '<div class="card card-product">';
                            card += '<img src="' + producto.imagen + '" alt="' + producto.producto + '" class="card-img-top">';
                            card += '<div class="card-body">';
                            card += '<h5 class="card-title">' + producto.producto + '</h5>';
                            card += '<p class="card-text">Precio: $' + producto.valorProducto + ' por unidad</p>';
                            card += '<p class="card-text">Cantidad: ' + producto.cantProducto + '</p>';
                            card += '<button data-idproducto="' + producto.id + '" data-nombre="' + producto.producto + '" data-precio="' + producto.valorProducto + '" data-imagen="' + producto.imagen + '" class="btn btn-primary agregarCarrito">Agregar al Carrito</button>';
                            card += '</div></div></div>';
                            $('#product-catalog').append(card);
                        });
                    } else {
                        $('#product-catalog').html('<p class="text-center">No se encontraron productos.</p>');
                    }
                } else {
                    console.error('La respuesta no es un array válido:', response);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    loadProducts();

    $('#search-bar, #filter-category, #filter-price, #sort-options').on('change keyup', function() {
        loadProducts();
    });
});
