// index.js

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
//carrusel
//----------------

$(document).ready(function(){
    $('.items').slick({
        infinite: true,
        lazyLoad: 'ondemand',
        slidesToShow: 3,
        slidesToScroll: 3,        
        autoplay: true, // Activar autoplay
        autoplaySpeed: 3000 // Velocidad de la transición automática en milisegundos (4 segundos)
    });
});

//----------------
//SCROLL
//----------------

$(document).ready(function() {
    $(window).scroll(function() {
        if ($(this).scrollTop() > 200) {
            $('#btnSubir').fadeIn();
        } else {
            $('#btnSubir').fadeOut();
        }
    });

    $('#btnSubir').click(function() {
        $("html, body").animate({ scrollTop: 0 }, 600);
        return false;
    });
});

//----------------
//Categorias&Productos
//----------------

 $(document).ready(function() {
    $('.ver-productos-btn').click(function() {
        var idCategoria = $(this).data('id');
        $.ajax({
            url: '/loto/controller/controllerCategoria.php',
            type: 'GET',
            data: { action: 'getProductosByCategoria', idCategoria: idCategoria },
            dataType: 'json',
            success: function(response) {
                // Limpiar el contenedor de productos
                $('#productos-container').empty();
                if (response.length > 0) {
                    // Si hay productos, agregarlos al modal
                    $.each(response, function(index, producto) {
                        var rutaImagen = producto.imagen; // Utilizar la ruta directamente desde la respuesta JSON
                        var card = '<div class="col-md-4 mb-4">';
                        card += '<div class="card card-product">';
                        card += '<img src="' + rutaImagen + '" alt="' + producto.producto + '" class="card-img-top">';
                        card += '<div class="card-body">';
                        card += '<h5 class="card-title">' + producto.producto + '</h5>';
                        card += '<p class="card-text">Precio: $' + producto.valorProducto + ' por unidad</p>';
                        card += '<p class="card-text">Cantidad: ' + producto.cantProducto + '</p>';
                        card += '<a href="views/auth/iniciar_sesion.php" class="btn btn-primary">Comprar</a>';
                        card += '</div></div></div>';
                        $('#productos-container').append(card);
                    });
                } else {
                    // Si no hay productos, mostrar un mensaje
                    $('#productos-container').html('<p class="text-center">No tenemos productos disponibles en esta categoría en este momento.</p>');
                }
                // Mostrar el modal
                $('#myModal').css('display', 'block');
            },
            error: function(xhr, status, error) {
                // Manejar errores de la solicitud
                console.error(xhr.responseText);
            }
        });
    });
    // Cerrar el modal cuando se hace clic en la "X"
    $('.close').click(function() {
        $('#myModal').css('display', 'none');
    });
});


// -----------------------
// Carrusel nuestra historia
// -----------------------
$(document).ready(function(){
    $(".owl-carousel").owlCarousel({
        items: 3,
        loop: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true
    });
});