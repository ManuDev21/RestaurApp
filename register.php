<?php 
// register.php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card bg-dark border-warning" data-aos="zoom-in" data-aos-delay="100">
                <div class="card-body p-5">
                    <h2 class="text-center text-warning mb-4"><i class="fas fa-user-plus me-2"></i> Crear Cuenta</h2>
                    
                    <form id="formRegister">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirmar_contrasena" class="form-label">Confirmar Contraseña</label>
                                <input type="password" class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-warning btn-lg">Registrarme</button>
                        </div>
                    </form>
                    <p class="text-center mt-4 text-primary">
                        ¿Ya tienes una cuenta? <a href="login.php" class="text-warning">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php';
?>