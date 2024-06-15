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
// SIDEBAR
function toggleNav() {
    var sidenav = document.getElementById("mySidenav");
    var overlay = document.getElementById("overlay");
    if (sidenav.style.width === "250px") {
        sidenav.style.width = "0";
        overlay.style.display = "none";
    } else {
        sidenav.style.width = "250px";
        overlay.style.display = "block";
    }
}

document.getElementById("overlay").addEventListener("click", function() {
    var sidenav = document.getElementById("mySidenav");
    var overlay = document.getElementById("overlay");
    sidenav.style.width = "0";
    overlay.style.display = "none";
});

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


//----------------
//Funciones del carrito
//----------------
document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM cargado");
    var loader = document.getElementById("loader-wrapper");
    setTimeout(function() {
        loader.style.display = "none";
    }, 400);
});

function openNav() {
    $("#mySidenav").css("width", "250px");
    $(".nav-left").css("margin-left", "250px");
}

function closeNav() {
    $("#mySidenav").css("width", "0");
    $(".nav-left").css("margin-left", "0");
}

function obtenerCarrito() {
    return JSON.parse(localStorage.getItem('carrito')) || [];
}

function guardarCarrito(carrito) {
    localStorage.setItem('carrito', JSON.stringify(carrito));
}

function actualizarContadorCarrito() {
    var carrito = obtenerCarrito();
    var totalCantidad = carrito.reduce((total, producto) => total + producto.cantidad, 0);
    $('#carrito-count').text(totalCantidad);
}

function agregarProductoAlCarrito(id, nombre, precio, imagen) {
    var carrito = obtenerCarrito();
    var productoExistente = carrito.find(producto => producto.id === id);

    if (productoExistente) {
        productoExistente.cantidad++;
    } else {
        carrito.push({ id: id, producto: nombre, precio: precio, imagen: imagen, cantidad: 1 });
    }

    guardarCarrito(carrito);
    mostrarCarrito();
    actualizarContadorCarrito();
}

function eliminarProductoDelCarrito(id) {
    var carrito = obtenerCarrito();
    carrito = carrito.filter(producto => producto.id !== id);
    guardarCarrito(carrito);
    mostrarCarrito();
    actualizarContadorCarrito();
}

function aumentarCantidad(id) {
    var carrito = obtenerCarrito();
    var producto = carrito.find(producto => producto.id === id);
    if (producto) {
        producto.cantidad++;
        guardarCarrito(carrito);
        mostrarCarrito();
        actualizarContadorCarrito();
    }
}

function disminuirCantidad(id) {
    var carrito = obtenerCarrito();
    var producto = carrito.find(producto => producto.id === id);
    if (producto) {
        if (producto.cantidad > 1) {
            producto.cantidad--;
        } else {
            eliminarProductoDelCarrito(id);
        }
        guardarCarrito(carrito);
        mostrarCarrito();
        actualizarContadorCarrito();
    }
}

function mostrarCarrito() {
    var carrito = obtenerCarrito();
    var carritoDropdown = $('#carritoDropdown');
    carritoDropdown.empty();

    if (carrito.length > 0) {
        carrito.forEach(function(producto) {
            var item = `
                <div class="producto-carrito" data-id="${producto.id}">
                    <img src="${producto.imagen}" alt="${producto.nombre}">
                    <div class="info-producto">
                        <p>${producto.nombre}</p>
                        <p>$${producto.precio} x ${producto.cantidad} = $${(producto.precio * producto.cantidad).toFixed(2)}</p>                    
                    <div class="controles-cantidad">
                        <button onclick="disminuirCantidad(${producto.id})">-</button>
                        <span>${producto.cantidad}</span>
                        <button onclick="aumentarCantidad(${producto.id})">+</button>
                    </div>
                    </div>
        <button class="btn-eliminar" onclick="eliminarProductoDelCarrito(${producto.id})">x</button>
                </div>`;
            carritoDropdown.append(item);
        });
        carritoDropdown.append('<button class="btn btn-primary btn-block" onclick="comprar()">Comprar</button>');
    } else {
        carritoDropdown.html('<p class="text-center">No hay productos seleccionados.</p>');
    }
}

function comprar() {
    alert('Funcionalidad de compra no implementada.');
}

$(document).ready(function() {
    mostrarCarrito();
    actualizarContadorCarrito();

    $(document).on('click', '.agregarCarrito', function() {
        var id = $(this).data('idproducto');
        var nombre = $(this).data('nombre');
        var precio = $(this).data('precio');
        var imagen = $(this).data('imagen');
        agregarProductoAlCarrito(id, nombre, precio, imagen);
    });

    $('.carrito-icon').on('mouseover', function() {
        $('#carritoDropdown').addClass('show');
        $('#carritoDropdown').attr('aria-expanded', 'true');
    }).on('mouseleave', function() {
        $('#carritoDropdown').removeClass('show');
        $('#carritoDropdown').attr('aria-expanded', 'false');
    });
});

//----------------
// Funciones de actualizar perfil
//----------------

function mostrarMensaje(status, message) {
    var alertClass = (status === 'success') ? 'alert-success' : 'alert-danger';
    var mensaje = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                    message +
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                    '<span aria-hidden="true">&times;</span>' +
                    '</button>' +
                  '</div>';
    $('form').prepend(mensaje);
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000); // Ocultar el mensaje después de 5 segundos
}

$(document).ready(function() {
    function mostrarMensaje(status, message, target) {
        var alertClass = (status === 'success') ? 'alert-success' : 'alert-danger';
        var mensaje = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                        message +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span>' +
                        '</button>' +
                      '</div>';
        $(target).prepend(mensaje);
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000); // Ocultar el mensaje después de 5 segundos
    }

    $('.edit-icon').click(function() {
        $('#direccionModal').modal('show');
    });

    $('#perfilForm').submit(function(event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '/loto/controller/controllerClientePerfil.php?action=actualizarPerfil',
            data: formData,
            dataType: 'json',
            success: function(response) {
                mostrarMensaje(response.status, response.message, 'form#perfilForm');
                if (response.status === 'success') {
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $('#contrasenaForm').submit(function(event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '/loto/controller/controllerClientePerfil.php?action=cambiarContrasena',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Ocultar el modal después de mostrar el mensaje
                    mostrarMensaje('success', response.message, 'form#perfilForm');
                    $('#contrasenaModal').modal('hide');
                } else {
                    mostrarMensaje('error', response.message, '#contrasenaModal .modal-body');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $('#direccionForm').submit(function(event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '/loto/controller/controllerClientePerfil.php?action=actualizarDireccion',
            data: formData,
            success: function(response) {
                console.log(response);
                // Aquí puedes agregar mostrarMensaje para feedback visual si es necesario
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
