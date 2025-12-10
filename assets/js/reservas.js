// assets/js/reservas.js

$(document).ready(function() {

    $('#formReserva').on('submit', function(e) {
        e.preventDefault(); 

        var formData = $(this).serialize(); 

        var fechaInput = $('#reserva_fecha').val();
        var fechaSeleccionada = new Date(fechaInput + 'T00:00:00'); 
        var hoy = new Date();
        hoy.setHours(0, 0, 0, 0); 

        if (fechaSeleccionada < hoy) {
            Swal.fire({
                icon: 'error',
                title: 'Fecha Inválida',
                text: 'No puedes reservar en una fecha pasada.'
            });
            return;
        }

        $.ajax({
            type: 'POST',
            url: 'procesar_reserva.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                   
                    Swal.fire({
                        icon: 'success',
                        title: '¡Reserva Solicitada!',
                        text: response.message,
                        confirmButtonText: 'Excelente'
                    });
                   
                    $('#formReserva').trigger('reset');
                } else {
                   
                    Swal.fire({
                        icon: 'error',
                        title: 'Error en la Reserva',
                        text: response.message
                    });
                }
            },
            error: function() {
               
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al conectar con el servidor. Intenta de nuevo.'
                });
            }
        });
    });
});