// assets/js/perfil.js
$(document).ready(function() {

    const swalMixin = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    // 1. Formulario de Datos Personales
    $('#formPerfilDatos').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'procesar_perfil.php',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    swalMixin.fire({ icon: 'success', title: response.message });
                    // Actualizar el nombre en el navbar (opcional, requiere recargar)
                    // $('.dropdown-toggle').text('Hola, ' + response.nuevo_nombre);
                } else {
                    swalMixin.fire({ icon: 'error', title: response.message });
                }
            }
        });
    });

    // 2. Formulario de Cambio de Contraseña
    $('#formPerfilPassword').on('submit', function(e) {
        e.preventDefault();
        
        var newPass = $('#new_password').val();
        var confirmPass = $('#confirm_password').val();

        if (newPass !== confirmPass) {
            swalMixin.fire({ icon: 'warning', title: 'Las nuevas contraseñas no coinciden.' });
            return;
        }

        if (newPass.length < 6) {
            swalMixin.fire({ icon: 'warning', title: 'La nueva contraseña debe tener al menos 6 caracteres.' });
            return;
        }

        $.ajax({
            type: 'POST',
            url: 'procesar_perfil.php',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    swalMixin.fire({ icon: 'success', title: response.message });
                    $('#formPerfilPassword').trigger('reset'); // Limpiar campos
                } else {
                    swalMixin.fire({ icon: 'error', title: response.message });
                }
            }
        });
    });

    // 3. Botón de Eliminar Cuenta
    $('#btnEliminarCuenta').on('click', function() {
        
        Swal.fire({
            icon: 'warning',
            title: '¿Estás absolutamente seguro?',
            text: "¡Esta acción no se puede deshacer! Escribe 'ELIMINAR' para confirmar.",
            input: 'text',
            inputPlaceholder: 'ELIMINAR',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar mi cuenta',
            confirmButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            preConfirm: (inputValue) => {
                if (inputValue !== 'ELIMINAR') {
                    Swal.showValidationMessage("Debes escribir 'ELIMINAR' para confirmar.");
                    return false;
                }
                return inputValue;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceder con la eliminación vía AJAX
                $.ajax({
                    type: 'POST',
                    url: 'procesar_perfil.php',
                    data: { action: 'delete_account' }, // Enviar la acción de eliminar
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Cuenta Eliminada',
                                text: 'Tu cuenta ha sido eliminada. Serás redirigido.',
                            }).then(() => {
                                window.location.href = 'register.php'; // Redirigir
                            });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    }
                });
            }
        });
    });

});