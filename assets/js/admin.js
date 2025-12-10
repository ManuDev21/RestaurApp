
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
});


$(document).ready(function() {

    if ($('#tablaPaquetes').length) {
        inicializarTablaPaquetes();
    }

    $('#formPaquete').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this); 
        
        $.ajax({
            url: 'procesar_paquetes.php',
            type: 'POST',
            data: formData,
            contentType: false, 
            processData: false, 
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({ icon: 'success', title: response.message });
                    $('#paqueteModal').modal('hide');
                    $('#tablaPaquetes').bootstrapTable('refresh'); 
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
            }
        });
    });

    $('#btnNuevoPaquete').on('click', function() {
        $('#formPaquete').trigger('reset');
        $('#id_paquete').val('0'); // Indicar que es nuevo
        $('#paqueteModalLabel').text('Añadir Nuevo Paquete');
    });

    if ($('#tablaReservas').length) {
        inicializarTablaReservas();
    }
    
    if ($('#tablaReseñas').length) {
        inicializarTablaReseñas();
    }

    if ($('#tablaBlog').length) {
        inicializarTablaBlog();
    }

    $('#formBlog').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        
        $.ajax({
            url: 'procesar_blog.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({ icon: 'success', title: response.message });
                    $('#blogModal').modal('hide');
                    $('#tablaBlog').bootstrapTable('refresh');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    });

    $('#btnNuevoBlog').on('click', function() {
        $('#formBlog').trigger('reset');
        $('#id_blog').val('0');
        $('#blogModalLabel').text('Añadir Nueva Entrada');
    });

    if ($('#tablaUsuarios').length) {
        inicializarTablaUsuarios();
    }

    $('#formUsuario').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'procesar_usuarios.php',
            type: 'POST',
            data: $(this).serialize(), 
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({ icon: 'success', title: response.message });
                    $('#usuarioModal').modal('hide');
                    $('#tablaUsuarios').bootstrapTable('refresh');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    });

    $('#btnNuevoUsuario').on('click', function() {
        $('#formUsuario').trigger('reset');
        $('#id_usuario').val('0');
        $('#contrasena').prop('disabled', false).prop('required', true);
        $('#usuarioModalLabel').text('Añadir Nuevo Usuario');
    });

}); 

function formatearAcciones(value, row, index, type) {
    let botones = '';

    if (type === 'reseña' && row.aprobada == 0) {
        botones += `<button class="btn btn-sm btn-success btn-aprobar me-1" data-id="${row.id}" title="Aprobar"><i class="fas fa-check"></i></button>`;
    }

    if (type === 'reserva') {
        botones += `<button class="btn btn-sm btn-info btn-ticket me-1" data-id="${row.id}" title="Generar Ticket"><i class="fas fa-receipt"></i></button>`;
    }
    
    if (type !== 'reserva' && type !== 'reseña') {
        botones += `<button class="btn btn-sm btn-warning btn-editar me-1" data-id="${row.id}" data-type="${type}" title="Editar"><i class="fas fa-edit"></i></button>`;
    }

    botones += `<button class="btn btn-sm btn-danger btn-eliminar" data-id="${row.id}" data-type="${type}" title="Eliminar"><i class="fas fa-trash"></i></button>`;
    
    return botones;
}

function inicializarTablaPaquetes() {
    $('#tablaPaquetes').bootstrapTable({
        url: 'procesar_paquetes.php?action=read', 
        method: 'get',
        pagination: true,
        search: true,
        showRefresh: true,
        columns: [
            { field: 'id', title: 'ID', sortable: true },
            { field: 'imagen', title: 'Imagen', formatter: formatearImagen },
            { field: 'nombre', title: 'Nombre', sortable: true },
            { field: 'descripcion', title: 'Descripción' },
            { field: 'precio', title: 'Precio', sortable: true, formatter: (v) => `$${parseFloat(v).toFixed(2)}` },
            { field: 'acciones', title: 'Acciones', formatter: (v,r,i) => formatearAcciones(v,r,i, 'paquete') }
        ]
    });
}

$(document).on('click', '.btn-editar[data-type="paquete"]', function() {
    let id = $(this).data('id');

    $.get(`procesar_paquetes.php?action=get_one&id=${id}`, function(data) {
        $('#id_paquete').val(data.id);
        $('#nombre').val(data.nombre);
        $('#descripcion').val(data.descripcion);
        $('#precio').val(data.precio);
        $('#paqueteModalLabel').text('Editar Paquete');
        $('#paqueteModal').modal('show');
    }, 'json');
});
$(document).on('click', '.btn-eliminar[data-type="paquete"]', function() {
    let id = $(this).data('id');
    confirmarEliminacion(id, 'procesar_paquetes.php', $('#tablaPaquetes'));
});

function formatearImagen(value, row) {
    let url = (value) ? `../assets/img/paquetes/${value}` : 'https://via.placeholder.com/100x75';
    return `<img src="${url}" alt="${row.nombre}" style="width: 100px; height: 75px; object-fit: cover; border-radius: 5px;">`;
}

function inicializarTablaReservas() {
    $('#tablaReservas').bootstrapTable({
        url: 'procesar_reservas.php?action=read',
        method: 'get',
        pagination: true,
        search: true,
        showRefresh: true,
        sortName: 'fecha',
        sortOrder: 'desc',
        columns: [
            { field: 'id', title: 'ID', sortable: true },
            { field: 'nombre', title: 'Nombre', sortable: true },
            { field: 'correo', title: 'Correo' },
            { field: 'telefono', title: 'Teléfono' },
            { field: 'fecha', title: 'Fecha', sortable: true },
            { field: 'hora', title: 'Hora' },
            { field: 'personas', title: 'Personas', sortable: true },
            { field: 'tipo_evento', title: 'Evento' },
            { field: 'acciones', title: 'Acciones', formatter: (v,r,i) => formatearAcciones(v,r,i, 'reserva') }
        ]
    });
}

$(document).on('click', '.btn-ticket', function() {

    let id = $(this).data('id');
    let data = $('#tablaReservas').bootstrapTable('getRowByUniqueId', id);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    doc.setFontSize(22);
    doc.setTextColor(255, 215, 0);
    doc.text('RestaurApp - Ticket de Reserva', 105, 20, { align: 'center' });
    
    doc.setFontSize(14);
    doc.setTextColor(0, 0, 0); 
    doc.text(`ID Reserva: ${data.id}`, 20, 40);
    doc.text(`Fecha: ${data.fecha}`, 20, 50);
    doc.text(`Hora: ${data.hora}`, 20, 60);
    
    doc.line(20, 70, 190, 70); 
    
    doc.text(`Nombre Cliente: ${data.nombre}`, 20, 80);
    doc.text(`Correo: ${data.correo}`, 20, 90);
    doc.text(`Teléfono: ${data.telefono}`, 20, 100);
    
    doc.setFontSize(16);
    doc.text(`Personas: ${data.personas}`, 20, 120);
    doc.text(`Tipo de Evento: ${data.tipo_evento}`, 20, 130);
    
    doc.save(`reserva_${data.id}_${data.nombre}.pdf`);
});
$(document).on('click', '.btn-eliminar[data-type="reserva"]', function() {
    let id = $(this).data('id');
    confirmarEliminacion(id, 'procesar_reservas.php', $('#tablaReservas'));
});

function inicializarTablaReseñas() {
    $('#tablaReseñas').bootstrapTable({
        url: 'procesar_reseñas.php?action=read',
        method: 'get',
        pagination: true,
        search: true,
        showRefresh: true,
        sortName: 'fecha',
        sortOrder: 'desc',
        columns: [
            { field: 'id', title: 'ID' },
            { field: 'nombre', title: 'Nombre', sortable: true },
            { field: 'calificacion', title: 'Calificación', sortable: true, formatter: (v) => `${v} ⭐` },
            { field: 'comentario', title: 'Comentario' },
            { field: 'fecha', title: 'Fecha', sortable: true },
            { field: 'aprobada', title: 'Estado', sortable: true, formatter: (v) => v == 1 ? '<span class="badge bg-success">Aprobada</span>' : '<span class="badge bg-warning text-dark">Pendiente</span>' },
            { field: 'acciones', title: 'Acciones', formatter: (v,r,i) => formatearAcciones(v,r,i, 'reseña') }
        ]
    });
}

$(document).on('click', '.btn-aprobar', function() {
    let id = $(this).data('id');
    $.post('procesar_reseñas.php', { action: 'approve', id: id }, function(response) {
        if (response.status === 'success') {
            Toast.fire({ icon: 'success', title: 'Reseña aprobada' });
            $('#tablaReseñas').bootstrapTable('refresh');
        } else {
            Swal.fire('Error', response.message, 'error');
        }
    }, 'json');
});
$(document).on('click', '.btn-eliminar[data-type="reseña"]', function() {
    let id = $(this).data('id');
    confirmarEliminacion(id, 'procesar_reseñas.php', $('#tablaReseñas'));
});

function inicializarTablaBlog() {
    $('#tablaBlog').bootstrapTable({
        url: 'procesar_blog.php?action=read',
        method: 'get',
        pagination: true,
        search: true,
        showRefresh: true,
        columns: [
            { field: 'id', title: 'ID' },
            { field: 'imagen', title: 'Imagen', formatter: formatearImagenBlog },
            { field: 'titulo', title: 'Título', sortable: true },
            { field: 'fecha', title: 'Fecha', sortable: true },
            { field: 'acciones', title: 'Acciones', formatter: (v,r,i) => formatearAcciones(v,r,i, 'blog') }
        ]
    });
}
function formatearImagenBlog(value, row) {
    let url = (value) ? `../assets/img/blog/${value}` : 'https://via.placeholder.com/100x75';
    return `<img src="${url}" alt="${row.titulo}" style="width: 100px; height: 75px; object-fit: cover; border-radius: 5px;">`;
}
// Eventos Blog
$(document).on('click', '.btn-editar[data-type="blog"]', function() {
    let id = $(this).data('id');
    $.get(`procesar_blog.php?action=get_one&id=${id}`, function(data) {
        $('#id_blog').val(data.id);
        $('#titulo').val(data.titulo);
        $('#descripcion').val(data.descripcion);
        $('#blogModalLabel').text('Editar Entrada de Blog');
        $('#blogModal').modal('show');
    }, 'json');
});
$(document).on('click', '.btn-eliminar[data-type="blog"]', function() {
    let id = $(this).data('id');
    confirmarEliminacion(id, 'procesar_blog.php', $('#tablaBlog'));
});


function inicializarTablaUsuarios() {
    $('#tablaUsuarios').bootstrapTable({
        url: 'procesar_usuarios.php?action=read',
        method: 'get',
        pagination: true,
        search: true,
        showRefresh: true,
        columns: [
            { field: 'id', title: 'ID' },
            { field: 'nombre_completo', title: 'Nombre', sortable: true },
            { field: 'email', title: 'Correo', sortable: true },
            { field: 'telefono', title: 'Teléfono' },
            { field: 'rol', title: 'Rol', sortable: true, formatter: (v) => v === 'administrador' ? `<span class="badge bg-warning text-dark">${v}</span>` : `<span class="badge bg-secondary">${v}</span>` },
            { field: 'acciones', title: 'Acciones', formatter: (v,r,i) => formatearAcciones(v,r,i, 'usuario') }
        ]
    });
}
// Eventos Usuarios
$(document).on('click', '.btn-editar[data-type="usuario"]', function() {
    let id = $(this).data('id');
    $.get(`procesar_usuarios.php?action=get_one&id=${id}`, function(data) {
        $('#id_usuario').val(data.id);
        $('#nombre_completo').val(data.nombre_completo);
        $('#email').val(data.email);
        $('#telefono').val(data.telefono);
        $('#direccion').val(data.direccion);
        $('#rol').val(data.rol);
        $('#contrasena').prop('disabled', true).prop('required', false).val('');
        $('#usuarioModalLabel').text('Editar Usuario (la contraseña no se puede modificar aquí)');
        $('#usuarioModal').modal('show');
    }, 'json');
});
$(document).on('click', '.btn-eliminar[data-type="usuario"]', function() {
    let id = $(this).data('id');
    confirmarEliminacion(id, 'procesar_usuarios.php', $('#tablaUsuarios'));
});


function confirmarEliminacion(id, urlProcesador, $tabla) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, ¡eliminar!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: urlProcesador,
                type: 'POST',
                data: {
                    action: 'delete',
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Toast.fire({ icon: 'success', title: response.message });
                        $tabla.bootstrapTable('refresh'); // Recargar la tabla
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                }
            });
        }
    });
}