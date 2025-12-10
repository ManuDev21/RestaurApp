// assets/js/auth.js

$(document).ready(function() {

    // 1. Manejador del formulario de LOGIN
    $('#formLogin').on('submit', function(e) {
        e.preventDefault(); // Evitar envío tradicional

        var formData = $(this).serialize(); // Obtener datos del form

        $.ajax({
            type: 'POST',
            url: 'procesar_login.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Inicio correcto
                    Swal.fire({
                        icon: 'success',
                        title: '¡Bienvenido!',
                        text: 'Inicio de sesión exitoso.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirigir según el rol
                        if (response.rol === 'administrador') {
                            window.location.href = 'admin/index.php';
                        } else {
                            window.location.href = 'index.php';
                        }
                    });
                } else {
                    // Error de credenciales
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Acceso',
                        text: response.message
                    });
                }
            },
            error: function() {
                // Error de servidor/AJAX
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al conectar con el servidor. Intenta de nuevo.'
                });
            }
        });
    });

    // 2. Manejador del formulario de REGISTRO
    $('#formRegister').on('submit', function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        var contrasena = $('#contrasena').val();
        var confirmar_contrasena = $('#confirmar_contrasena').val();

        // Validación de contraseñas
        if (contrasena !== confirmar_contrasena) {
            Swal.fire({
                icon: 'warning',
                title: 'Contraseñas no coinciden',
                text: 'Por favor, verifica tu contraseña.'
            });
            return; // Detener ejecución
        }

        // Validación de longitud de contraseña
        if (contrasena.length < 6) {
            Swal.fire({
                icon: 'warning',
                title: 'Contraseña débil',
                text: 'La contraseña debe tener al menos 6 caracteres.'
            });
            return;
        }

        // Envío AJAX
        $.ajax({
            type: 'POST',
            url: 'procesar_registro.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Registro correcto
                    Swal.fire({
                        icon: 'success',
                        title: '¡Registro Exitoso!',
                        text: response.message,
                    }).then(() => {
                        window.location.href = 'login.php'; // Redirigir al login
                    });
                } else {
                    // Error (ej. email duplicado)
                    Swal.fire({
                        icon: 'error',
                        title: 'Error en el Registro',
                        text: response.message
                    });
                }
            },
            error: function() {
                // Error de servidor/AJAX
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al conectar con el servidor.'
                });
            }
        });
    });

});