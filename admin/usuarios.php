<?php
// admin/usuarios.php
include 'includes/admin_header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-warning">Gestión de Usuarios</h1>
    <button class="btn btn-warning" id="btnNuevoUsuario" data-bs-toggle="modal" data-bs-target="#usuarioModal">
        <i class="fas fa-plus me-2"></i> Añadir Usuario
    </button>
</div>

<div class="table-responsive">
    <table id="tablaUsuarios" 
           class="table table-dark table-hover"
           data-toggle="table"
           data-url="procesar_usuarios.php?action=read"
           data-pagination="true"
           data-search="true"
           data-unique-id="id">
        <thead>
            <tr>
                <th data-field="id" data-sortable="true">ID</th>
                <th data-field="nombre_completo" data-sortable="true">Nombre</th>
                <th data-field="email" data-sortable="true">Correo</th>
                <th data-field="telefono">Teléfono</th>
                <th data-field="rol" data-sortable="true" data-formatter="formatearRol">Rol</th>
                <th data-field="acciones" data-formatter="formatearAccionesUsuario">Acciones</th>
            </tr>
        </thead>
    </table>
</div>

<div class="modal fade" id="usuarioModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-light">
            <form id="formUsuario">
                <div class="modal-header border-warning">
                    <h5 class="modal-title text-warning" id="usuarioModalLabel">Añadir Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id_usuario" id="id_usuario" value="0">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre_completo" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                        <small class="text-secondary" id="passHelp">Requerida para usuarios nuevos. Dejar vacío al editar para no cambiarla.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="rol" class="form-label">Rol</label>
                            <select class="form-select bg-dark text-light" id="rol" name="rol" required>
                                <option value="cliente">Cliente</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-warning">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Funciones JS para formatear (ya están en admin.js)
function formatearRol(value) { return value === 'administrador' ? `<span class="badge bg-warning text-dark">${value}</span>` : `<span class="badge bg-secondary">${value}`; }
function formatearAccionesUsuario(value, row, index) { return formatearAcciones(value, row, index, 'usuario'); }
</script>

<?php
include 'includes/admin_footer.php'; 
?>