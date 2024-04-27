// index.js

document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM cargado");
    var loader = document.getElementById("loader-wrapper");
    setTimeout(function() {
        loader.style.display = "none";
    }, 400);
});



var itemsContainer = document.querySelector('.items-container');
var items = document.querySelectorAll('.item');
var currentIndex = 0;

function moveLeft() {
    currentIndex--;
    if (currentIndex < 0) {
        currentIndex = items.length - 1;
    }
    updateCarousel();
}

function moveRight() {
    currentIndex++;
    if (currentIndex >= items.length) {
        currentIndex = 0;
    }
    updateCarousel();
}

function updateCarousel() {
    var itemWidth = items[0].offsetWidth;
    itemsContainer.style.transform = 'translateX(' + (-itemWidth * currentIndex) + 'px)';
}

function redirect(url) {
    window.location.href = url;
}
