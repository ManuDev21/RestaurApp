<?php
// admin/reseñas.php
include 'includes/admin_header.php'; 
?>

<h1 class="text-warning mb-4">Gestión de Reseñas</h1>
<p class="text-secondary">Aquí puedes aprobar o eliminar las reseñas enviadas por los usuarios.</p>

<div class="table-responsive">
    <table id="tablaReseñas"
           class="table table-dark table-hover"
           data-toggle="table"
           data-url="procesar_reseñas.php?action=read"
           data-pagination="true"
           data-search="true"
           data-unique-id="id"
           data-sort-name="fecha"
           data-sort-order="desc">
        <thead>
            <tr>
                <th data-field="id" data-sortable="true">ID</th>
                <th data-field="nombre" data-sortable="true">Nombre</th>
                <th data-field="calificacion" data-sortable="true">Cal.</th>
                <th data-field="comentario">Comentario</th>
                <th data-field="fecha" data-sortable="true">Fecha</th>
                <th data-field="aprobada" data-sortable="true" data-formatter="formatearEstadoReseña">Estado</th>
                <th data-field="acciones" data-formatter="formatearAccionesReseña">Acciones</th>
            </tr>
        </thead>
    </table>
</div>

<script>
// Funciones JS para formatear (ya están en admin.js)
function formatearEstadoReseña(value) { return value == 1 ? '<span class="badge bg-success">Aprobada</span>' : '<span class="badge bg-warning text-dark">Pendiente</span>'; }
function formatearAccionesReseña(value, row, index) { return formatearAcciones(value, row, index, 'reseña'); }
</script>

<?php
include 'includes/admin_footer.php'; 
?>