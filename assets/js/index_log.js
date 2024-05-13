// index_log.js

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
//INICIO DE SESIÓN
//----------------

document.addEventListener("DOMContentLoaded", function() {
    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function(event) {
        event.preventDefault(); // Evitar que el formulario se envíe automáticamente

        // Obtener los valores del formulario
        const usuario = formulario.querySelector("#usuarioInicio").value;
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
        const params = `usuarioInicio=${usuario}&contrasena=${contrasena}&recordar=${recordar}`;
        xhr.send(params);
    });

    function mostrarMensaje(mensaje) {
        // Mostrar el mensaje de error en la parte superior del formulario
        const mensajeError = document.querySelector("#mensaje-error");
        mensajeError.textContent = mensaje;
        mensajeError.style.display = "block";
    }
});
//----------------
// REGISTRARSE
//----------------

document.addEventListener("DOMContentLoaded", function() {
    const formulario = document.querySelector("form");

    formulario.addEventListener("submit", function(event) {
        event.preventDefault(); // Evitar que el formulario se envíe automáticamente

        // Obtener los valores del formulario
        const usuario = formulario.querySelector("#usuarioInicio").value;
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
        const params = `usuarioInicio=${usuario}&contrasena=${contrasena}&recordar=${recordar}`;
        xhr.send(params);
    });

    function mostrarMensaje(mensaje) {
        // Mostrar el mensaje de error en la parte superior del formulario
        const mensajeError = document.querySelector("#mensaje-error");
        mensajeError.textContent = mensaje;
        mensajeError.style.display = "block";
    }
});

//----------------
// REGISTRARSE
//----------------

function displayStep(stepNumber) {
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step3').style.display = 'none';
    document.getElementById('step' + stepNumber).style.display = 'block';
}

function validateFields(fields) {
    var isValid = true;
    fields.forEach(function(field) {
        if ($(field).val().trim() === '') {
            isValid = false;
            $(field).addClass('is-invalid');  // Agrega clase para indicar error
        } else {
            $(field).removeClass('is-invalid'); // Elimina clase de error
        }
    });
    return isValid;
}

function isValidEmail(email) {
    // Expresión regular para validar un correo electrónico
    var regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    return regex.test(email);
}

function validarContrasena(contrasena) {
    // Expresión regular para validar la contraseña
    var regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,14}$/;
    console.log('Contraseña válida:', regex.test(contrasena));
    return regex.test(contrasena);
}

function proceedToStep(step) {
    var valid = true;
    // Validaciones específicas para cada paso
    switch (step - 1) {
        case 1:
            valid = validateFields(['#tipoDoc', '#numeroDocumento', '#nombre', '#apellido', '#genero', '#tipoPersona', '#email', '#celular']);
            // Validación adicional para el correo electrónico
            if (!isValidEmail($('#email').val())) {
                valid = false;
                $('#email').addClass('is-invalid');  // Agrega clase para indicar error
            } else {
                $('#email').removeClass('is-invalid'); // Elimina clase de error
            }
            // Llamada AJAX para verificar número de documento
            $.ajax({
                url: '/loto/controller/controllerRegistroCliente.php',
                method: 'POST',
                data: { numeroDocumento: $('#numeroDocumento').val() },
                success: function(response) {
                    if (response === 'registrado') {
                        valid = false;
                        $('#numeroDocumento').addClass('is-invalid');
                        alert('El número de documento ya está registrado.');
                    }
                }
            });
            // Llamada AJAX para verificar número de celular
            $.ajax({
                url: '/loto/controller/controllerRegistroCliente.php',
                method: 'POST',
                data: { celular: $('#celular').val() },
                success: function(response) {
                    if (response === 'registrado') {
                        valid = false;
                        $('#celular').addClass('is-invalid');
                        alert('El número de celular ya está registrado.');
                    }
                }
            });
            break;
        case 2:
            valid = validateFields(['#tipoVia', '#numeroViaPrincipal', '#tipoViaSecundaria', '#numeroViaSecundaria', '#numeroCasa', '#complemento', '#ciudad', '#barrio']);
            break;
        case 3:
            valid = validateFields(['#usuario', '#password', '#confirmPassword']);
            // Validar la fortaleza de la contraseña
            if (!validarContrasena($('#password').val())) {
                valid = false;
                $('#password').addClass('is-invalid');  // Agrega clase para indicar error
                alert('La contraseña debe tener entre 8 y 14 caracteres, al menos una mayúscula, un número y un carácter especial.');
            } else {
                $('#password').removeClass('is-invalid'); // Elimina clase de error
            }
            // Validar que las contraseñas coincidan
            if ($('#password').val() !== $('#confirmPassword').val()) {
                valid = false;
                $('#confirmPassword').addClass('is-invalid');  // Agrega clase para indicar error
                alert('Las contraseñas no coinciden.');
            } else {
                $('#confirmPassword').removeClass('is-invalid'); // Elimina clase de error
            }
            // Llamada AJAX para verificar correo electrónico
            $.ajax({
                url: '/loto/controller/controllerRegistroCliente.php',
                method: 'POST',
                data: { correo: $('#email').val() },
                success: function(response) {
                    if (response === 'registrado') {
                        valid = false;
                        $('#email').addClass('is-invalid');
                        alert('El correo electrónico ya está registrado.');
                    }
                }
            });
            break;
    }
    // Si el paso actual es válido, muestra el siguiente
    if (valid) {
        displayStep(step);
    }
}

function goBackToStep(step) {
    displayStep(step);
}

$(document).ready(function() {
    if ($('#registroForm').length) {
        displayStep(1);

        $('#registroForm').submit(function(event) {
            event.preventDefault();
            // Validar todos los pasos antes de enviar el formulario
            var validStep1 = validateFields(['#tipoDoc', '#numeroDocumento', '#nombre', '#apellido', '#genero', '#tipoPersona', '#email', '#celular']);
            var validStep2 = validateFields(['#tipoVia', '#numeroViaPrincipal', '#tipoViaSecundaria', '#numeroViaSecundaria', '#numeroCasa', '#complemento', '#ciudad', '#barrio']);
            var validStep3 = validateFields(['#usuarioRegistro', '#password', '#confirmPassword']);

            if (!isValidEmail($('#email').val())) {
                validStep1 = false;
                $('#email').addClass('is-invalid');
            }

            var password = $('#password').val();
            var confirmPassword = $('#confirmPassword').val();

            if (password !== confirmPassword) {
                validStep3 = false;
                $('#password, #confirmPassword').addClass('is-invalid');
                alert('Las contraseñas no coinciden.');
            }

            if (validStep1 && validStep2 && validStep3) {
                $.ajax({
                    url: '/loto/controller/controllerRegistroCliente.php',
                    method: 'POST',
                    data: $('#registroForm').serialize(),
                    success: function(response) {
                        // Insertamos la respuesta en el div #formMessage
                        $('#formMessage').html(response);
                        // Removemos las clases de error y éxito
                        $('#formMessage').removeClass('error-message success-message');
                        // Agregamos la clase adecuada según el tipo de mensaje
                        if ($('#formMessage').hasClass('error')) {
                            $('#formMessage').addClass('error-message');
                        } else if ($('#formMessage').hasClass('success')) {
                            $('#formMessage').addClass('success-message');
                            // Envío del correo electrónico de registro si el registro fue exitoso
                            // Aquí asumimos que la respuesta 'success' indica un registro exitoso
                            if (response.trim() === '¡Registro exitoso!') {
                                // Obtener los datos del formulario
                                var datosFormulario = $('#registroForm').serializeArray();
                                var email = '';
                                var primerNombre = '';
                                var segundoNombre = '';
                                var primerApellido = '';
                                var segundoApellido = '';
                                var usuarioRegistro = '';
                                // Buscar y asignar los valores correspondientes
                                datosFormulario.forEach(function(item) {
                                    if (item.name === 'email') {
                                        email = item.value;
                                    } else if (item.name === 'nombre') {
                                        primerNombre = item.value;
                                    } else if (item.name === 'segundoNombre') {
                                        segundoNombre = item.value;
                                    } else if (item.name === 'apellido') {
                                        primerApellido = item.value;
                                    } else if (item.name === 'segundoApellido') {
                                        segundoApellido = item.value;
                                    } else if (item.name === 'usuario') {
                                        usuarioRegistro = item.value;
                                    }
                                });
                                // Llamar a la función para enviar el correo electrónico de registro
                                enviarCorreoRegistro(email, primerNombre, segundoNombre, primerApellido, segundoApellido, usuarioRegistro);
                            }
                        }
                    }
                });
            }
        });
    }
});
