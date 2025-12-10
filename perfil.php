<?php 
// perfil.php
include 'includes/header.php'; // Carga sesión, CDN, <body>

// --- SEGURIDAD ---
// Si el usuario no está logueado, redirigir al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
// --- FIN SEGURIDAD ---

include 'includes/navbar.php'; // Carga el navbar

// Incluir conexión para obtener datos del usuario
include 'includes/conexion.php';
$usuario = null;
try {
    $stmt = $pdo->prepare("SELECT nombre_completo, email, telefono, direccion FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['id_usuario']]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    // Manejar error si no se encuentra al usuario
}

?>

<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <h2 class="text-warning text-center mb-5" data-aos="fade-down">
                <i class="fas fa-user-cog"></i> Mi Perfil
            </h2>

            <div class="card bg-dark border-warning mb-4" data-aos="fade-up">
                <div class="card-header text-warning fs-5">Datos Personales</div>
                <div class="card-body p-4">
                    <form id="formPerfilDatos">
                        <input type="hidden" name="action" value="update_data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo Electrónico (No editable)</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" disabled readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($usuario['direccion'] ?? ''); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                    </form>
                </div>
            </div>

            <div class="card bg-dark border-warning mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header text-warning fs-5">Cambiar Contraseña</div>
                <div class="card-body p-4">
                    <form id="formPerfilPassword">
                        <input type="hidden" name="action" value="update_password">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="current_password" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="new_password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="confirm_password" class="form-label">Confirmar Nueva</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning">Actualizar Contraseña</button>
                    </form>
                </div>
            </div>

            <div class="card bg-dark border-danger" data-aos="fade-up" data-aos-delay="200">
                <div class="card-header text-danger fs-5">Zona de Peligro</div>
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-light">Eliminar esta cuenta</h5>
                        <p class="text-secondary mb-0">Esta acción no se puede deshacer. Perderás todos tus pedidos y datos.</p>
                    </div>
                    <button class="btn btn-danger" id="btnEliminarCuenta">
                        <i class="fas fa-trash-alt me-2"></i> Eliminar mi Cuenta
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="assets/js/perfil.js"></script>

<?php 
include 'includes/footer.php'; // Carga JS y cierra </html>
?>