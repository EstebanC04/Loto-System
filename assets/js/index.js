// index.js

document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM cargado");
    var loader = document.getElementById("loader-wrapper");
    setTimeout(function() {
        loader.style.display = "none";
    }, 400);
});

$(document).ready(function(){
    $('.items').slick({
        infinite: true,
        lazyLoad: 'ondemand',
        slidesToShow: 3,
        slidesToScroll: 3,
        arrows: true, // Mostrar flechas de navegación
        autoplay: true, // Activar autoplay
        autoplaySpeed: 3000 // Velocidad de la transición automática en milisegundos (4 segundos)
    });
});
