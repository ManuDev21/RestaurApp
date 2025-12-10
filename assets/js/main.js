// assets/js/main.js

$(document).ready(function() {

    // 1. Efecto Sticky del Navbar
    var navbar = $('#mainNavbar');
    
    // Función para manejar el scroll
    function handleNavbarScroll() {
        if ($(window).scrollTop() > 50) {
            // Añadir clase cuando se hace scroll
            navbar.addClass('navbar-scrolled bg-black');
            navbar.removeClass('bg-dark'); // Usar negro sólido
        } else {
            // Quitar clase en el top
            navbar.removeClass('navbar-scrolled bg-black');
            navbar.addClass('bg-dark'); // Volver al color base
        }
    }

    // Ejecutar la función al cargar la página (por si se recarga con scroll)
    handleNavbarScroll();

    // Ejecutar la función al hacer scroll
    $(window).on('scroll', handleNavbarScroll);


    // 2. Manejador del Formulario de Contacto (Simulación)
    $('#formContacto').on('submit', function(e) {
        e.preventDefault();

        // Validar campos (ejemplo simple)
        var nombre = $('#contact_nombre').val();
        var correo = $('#contact_correo').val();
        var mensaje = $('#contact_mensaje').val();

        if (nombre === '' || correo === '' || mensaje === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                text: 'Por favor, rellena todos los campos del formulario.'
            });
            return;
        }

        // Simulación de envío (aquí iría Email.js)
        Swal.fire({
            icon: 'success',
            title: '¡Mensaje Enviado!',
            text: 'Gracias por contactarnos. Te responderemos pronto.',
        });

        // Limpiar formulario
        $(this).trigger('reset');
    });

    // 3. Manejador de Formulario de Reseña (AJAX)
    $('#formReseña').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: 'procesar_reseña.php',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Gracias por tu reseña!',
                        text: 'Tu reseña ha sido enviada y está pendiente de aprobación.',
                    });
                    $('#formReseña').trigger('reset');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                    });
                }
            }
        });
    });
});