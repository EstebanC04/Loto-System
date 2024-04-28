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
    // Lógica para cargar las categorías al cargar la página
    cargarCategorias();

    // Lógica para cargar productos por categoría cuando se hace clic en una categoría
    $('.categoria-btn').click(function() {
        var idCategoria = $(this).data('id');
        cargarProductosPorCategoria(idCategoria);
    });

    // Lógica para mostrar la vista previa del producto en un pop-up cuando se hace clic en un producto
    $(document).on('click', '.producto-preview', function() {
        var idProducto = $(this).data('id');
        mostrarPopupProducto(idProducto);
    });
});

function cargarCategorias() {
    $.ajax({
        url: 'controller.php',
        type: 'GET',
        data: { action: 'getCategorias' },
        dataType: 'json',
        success: function(response) {
            // Manejar la respuesta y mostrar las categorías en la página
            // (puedes usar esta respuesta para crear botones o enlaces para cada categoría)
        },
        error: function(xhr, status, error) {
            // Manejar errores de la solicitud
        }
    });
}

function cargarProductosPorCategoria(idCategoria) {
    $.ajax({
        url: 'controller.php',
        type: 'GET',
        data: { action: 'getProductosByCategoria', idCategoria: idCategoria },
        dataType: 'json',
        success: function(response) {
            // Manejar la respuesta y mostrar los productos en la página
            // (puedes usar esta respuesta para crear elementos HTML para cada producto)
        },
        error: function(xhr, status, error) {
            // Manejar errores de la solicitud
        }
    });
}

function mostrarPopupProducto(idProducto) {
    // Lógica para mostrar el pop-up con la información del producto seleccionado
    // (puedes usar HTML y CSS para diseñar el pop-up y mostrar la información del producto)
}
