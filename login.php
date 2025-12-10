<?php 
// login.php
include 'includes/header.php'; // Carga CDN, <body>
include 'includes/navbar.php'; // Carga el navbar
?>

<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card bg-dark border-warning" data-aos="zoom-in">
                <div class="card-body p-5">
                    <h2 class="text-center text-warning mb-4"><i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión</h2>
                    
                    <form id="formLogin">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="contrasena" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">Entrar</button>
                        </div>
                    </form>
                    <p class="text-center mt-4 text-danger">
                        ¿No tienes una cuenta? <a href="register.php" class="text-warning">Regístrate aquí</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; // Carga JS y cierra </html>
?>