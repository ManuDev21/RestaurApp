$(document).ready(function() {
    
    // Inicializar el carrito desde localStorage
    let carrito = JSON.parse(localStorage.getItem('restaurapp_carrito')) || {};

    // Función para guardar el carrito en localStorage
    function guardarCarrito() {
        localStorage.setItem('restaurapp_carrito', JSON.stringify(carrito));
        actualizarContador();
        actualizarModalCarrito();
    }

    // Función para actualizar el contador del navbar
    function actualizarContador() {
        let totalItems = 0;
        for (let id in carrito) {
            totalItems += carrito[id].cantidad;
        }
        $('#cart-counter').text(totalItems);
    }

    // Función para renderizar los items en el modal
    function actualizarModalCarrito() {
        const container = $('#cart-items-container');
        container.empty();
        let subtotal = 0;

        if (Object.keys(carrito).length === 0) {
            container.html('<p class="text-center text-secondary">Tu carrito está vacío.</p>');
            $('#cart-total').text('$0.00');
            return;
        }

        let table = $('<table class="table table-dark table-hover align-middle"></table>');
        table.append('<thead><tr><th>Producto</th><th>Precio</th><th>Cant.</th><th>Total</th><th></th></tr></thead>');
        let tbody = $('<tbody></tbody>');

        for (let id in carrito) {
            const item = carrito[id];
            const itemTotal = item.precio * item.cantidad;
            subtotal += itemTotal;

            let fila = `
                <tr>
                    <td>
                        <img src="${item.imagen}" alt="${item.nombre}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                        ${item.nombre}
                    </td>
                    <td>$${parseFloat(item.precio).toFixed(2)}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm bg-dark text-light cart-item-qty" value="${item.cantidad}" min="1" max="10" data-id="${id}" style="width: 70px;">
                    </td>
                    <td>$${itemTotal.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger btn-remove-item" data-id="${id}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(fila);
        }

        table.append(tbody);
        container.append(table);
        $('#cart-total').text(`$${subtotal.toFixed(2)}`);
    }

    // ---- MANEJADORES DE EVENTOS ----

    // 1. Clic en "Agregar al Carrito"
    $(document).on('click', '.btn-add-cart', function() {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const precio = parseFloat($(this).data('precio'));
        const imagen = $(this).data('imagen');

        if (carrito[id]) {
            // Si ya existe, sumar cantidad
            carrito[id].cantidad++;
        } else {
            // Si es nuevo, agregarlo
            carrito[id] = {
                nombre: nombre,
                precio: precio,
                imagen: imagen,
                cantidad: 1
            };
        }

        guardarCarrito();

        // Alerta Toast de confirmación
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '¡Añadido al carrito!',
            text: `${nombre} fue agregado.`,
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    });

    // 2. Clic en "Eliminar" (dentro del modal)
    $(document).on('click', '.btn-remove-item', function() {
        const id = $(this).data('id');
        if (carrito[id]) {
            delete carrito[id];
            guardarCarrito();
        }
    });

    // 3. Cambio de Cantidad (dentro del modal)
    $(document).on('change', '.cart-item-qty', function() {
        const id = $(this).data('id');
        let nuevaCantidad = parseInt($(this).val());

        if (nuevaCantidad <= 0) {
            delete carrito[id];
        } else {
            carrito[id].cantidad = nuevaCantidad;
        }
        guardarCarrito();
    });

    // 4. Al abrir el modal, asegurarse que esté actualizado
    $('#cartModal').on('show.bs.modal', function() {
        actualizarModalCarrito();
    });

    // 5. Clic en "Confirmar Pedido" (Checkout)
    $('#btn-checkout').on('click', function() {
        // Verificar si el carrito está vacío
        if (Object.keys(carrito).length === 0) {
            Swal.fire('Carrito Vacío', 'No puedes realizar un pedido sin productos.', 'warning');
            return;
        }

        // Enviar datos al servidor vía AJAX
        $.ajax({
            type: 'POST',
            url: 'procesar_pedido.php',
            data: { 
                carrito: JSON.stringify(carrito) 
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Limpiar carrito
                    carrito = {};
                    guardarCarrito();
                    
                    // Cerrar modal
                    $('#cartModal').modal('hide');

                    // Mensaje de éxito
                    Swal.fire({
                        icon: 'success',
                        title: '¡Pedido Realizado!',
                        text: response.message,
                        confirmButtonText: 'Entendido'
                    });

                } else if (response.status === 'auth_required') {
                    // Si el usuario no está logueado
                    Swal.fire({
                        icon: 'warning',
                        title: 'Inicio de Sesión Requerido',
                        text: response.message,
                        showCancelButton: true,
                        confirmButtonText: 'Iniciar Sesión',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'login.php';
                        }
                    });

                } else {
                    // Otro tipo de error
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error del Servidor', 'No se pudo procesar el pedido. Intenta más tarde.', 'error');
            }
        });
    });

    // Carga inicial al cargar la página
    actualizarContador();
});