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
//INICIO DE SEIÓN
//----------------

document.addEventListener("DOMContentLoaded", function() {
    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function(event) {
        event.preventDefault(); // Evitar que el formulario se envíe automáticamente

        // Obtener los valores del formulario
        const usuario = formulario.querySelector("#usuario").value;
        const contrasena = formulario.querySelector("#contrasena").value;
        const recordar = formulario.querySelector("#recordar").value;

        // Realizar la petición AJAX al controlador PHP
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/loto/controller/controllerSesion.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Respuesta recibida
                    const responseData = JSON.parse(xhr.responseText);
                    if (responseData.status === 'success') {
                        // Si la respuesta indica éxito, redirigir
                        window.location.href = responseData.redirectUrl;
                    } else {
                        // Si no, mostrar el mensaje de error
                        mostrarMensaje(responseData.message);
                    }
                } else {
                    // Ocurrió un error al enviar la petición
                    mostrarMensaje("Error de conexión");
                }
            }
        };

        // Enviar los datos del formulario al controlador PHP
        const params = `usuario=${usuario}&contrasena=${contrasena}&recordar=${recordar}`;
        xhr.send(params);
    });

    function mostrarMensaje(mensaje) {
        // Mostrar el mensaje de error en la parte superior del formulario
        const mensajeError = document.querySelector("#mensaje-error");
        mensajeError.textContent = mensaje;
        mensajeError.style.display = "block";
    }
});
