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
