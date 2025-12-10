<?php
// admin/blog.php
include 'includes/admin_header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-warning">Gestión del Blog</h1>
    <button class="btn btn-warning" id="btnNuevoBlog" data-bs-toggle="modal" data-bs-target="#blogModal">
        <i class="fas fa-plus me-2"></i> Añadir Entrada
    </button>
</div>

<div class="table-responsive">
    <table id="tablaBlog" 
           class="table table-dark table-hover"
           data-toggle="table"
           data-url="procesar_blog.php?action=read"
           data-pagination="true"
           data-search="true"
           data-unique-id="id">
        <thead>
            <tr>
                <th data-field="id" data-sortable="true">ID</th>
                <th data-field="imagen" data-formatter="formatearImagenBlog">Imagen</th>
                <th data-field="titulo" data-sortable="true">Título</th>
                <th data-field="fecha" data-sortable="true">Fecha</th>
                <th data-field="acciones" data-formatter="formatearAccionesBlog">Acciones</th>
            </tr>
        </thead>
    </table>
</div>

<div class="modal fade" id="blogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-light">
            <form id="formBlog" enctype="multipart/form-data">
                <div class="modal-header border-warning">
                    <h5 class="modal-title text-warning" id="blogModalLabel">Añadir Entrada</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id_blog" id="id_blog" value="0">
                    
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción (Completa)</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="8" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/jpeg,image/png">
                    </div>
                </div>
                <div class="modal-footer border-warning">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Guardar Entrada</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Funciones JS para formatear (ya están en admin.js)
function formatearImagenBlog(value, row) { return formatearImagenBlog(value, row); }
function formatearAccionesBlog(value, row, index) { return formatearAcciones(value, row, index, 'blog'); }
</script>

<?php
include 'includes/admin_footer.php'; 
?>