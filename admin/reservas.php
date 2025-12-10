<?php
// admin/reservas.php
include 'includes/admin_header.php'; 
?>

<h1 class="text-warning mb-4">Gestión de Reservas</h1>

<div class="table-responsive">
    <table id="tablaReservas"
           class="table table-dark table-hover"
           data-toggle="table"
           data-url="procesar_reservas.php?action=read"
           data-pagination="true"
           data-search="true"
           data-unique-id="id"
           data-sort-name="fecha"
           data-sort-order="desc">
        <thead>
            <tr>
                <th data-field="id" data-sortable="true">ID</th>
                <th data-field="nombre" data-sortable="true">Nombre</th>
                <th data-field="correo">Correo</th>
                <th data-field="telefono">Teléfono</th>
                <th data-field="fecha" data-sortable="true">Fecha</th>
                <th data-field="hora">Hora</th>
                <th data-field="personas" data-sortable="true">Personas</th>
                <th data-field="tipo_evento">Evento</th>
                <th data-field="acciones" data-formatter="formatearAccionesReserva">Acciones</th>
            </tr>
        </thead>
    </table>
</div>

<script>
function formatearAccionesReserva(value, row, index) { return formatearAcciones(value, row, index, 'reserva'); }
</script>

<?php
include 'includes/admin_footer.php'; 
?>