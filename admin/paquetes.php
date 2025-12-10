<?php
// admin/paquetes.php
include 'includes/admin_header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-warning">Gestión de Paquetes</h1>
    <button class="btn btn-warning" id="btnNuevoPaquete" data-bs-toggle="modal" data-bs-target="#paqueteModal">
        <i class="fas fa-plus me-2"></i> Añadir Paquete
    </button>
</div>

<div class="table-responsive">
    <table id="tablaPaquetes" 
           class="table table-dark table-hover"
           data-toggle="table"
           data-url="procesar_paquetes.php?action=read"
           data-pagination="true"
           data-search="true"
           data-unique-id="id">
        <thead class="thead-dark">
            <tr>
                <th data-field="id" data-sortable="true">ID</th>
                <th data-field="imagen" data-formatter="formatearImagen">Imagen</th>
                <th data-field="nombre" data-sortable="true">Nombre</th>
                <th data-field="descripcion">Descripción</th>
                <th data-field="precio" data-sortable="true" data-formatter="formatearPrecio">Precio</th>
                <th data-field="acciones" data-formatter="formatearAccionesPaquete">Acciones</th>
            </tr>
        </thead>
    </table>
</div>

<div class="modal fade" id="paqueteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-light">
            <form id="formPaquete" enctype="multipart/form-data">
                <div class="modal-header border-warning">
                    <h5 class="modal-title text-warning" id="paqueteModalLabel">Añadir Paquete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="save"> <input type="hidden" name="id_paquete" id="id_paquete" value="0">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Paquete</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio (Ej: 199.99)</label>
                            <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="imagen" class="form-label">Imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/jpeg,image/png">
                            <small class="text-secondary">Dejar vacío si no se desea cambiar la imagen actual (al editar).</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-warning">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Guardar Paquete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatearPrecio(value) { return `$${parseFloat(value).toFixed(2)}`; }
function formatearAccionesPaquete(value, row, index) { return formatearAcciones(value, row, index, 'paquete'); }
</script>

<?php
include 'includes/admin_footer.php'; 
?>