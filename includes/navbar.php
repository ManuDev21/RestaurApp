<?php
// includes/navbar.php
// Aseguramos que la sesión esté iniciada en header.php, pero volvemos a verificar
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand animate__animated animate__pulse animate__infinite" href="index.php">
            <i class="fas fa-utensils"></i> RestaurApp
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php#inicio">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#paquetes">Paquetes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#reservar">Reservar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#reseñas">Reseñas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#galeria">Galería</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#blog">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#contacto">Contacto</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                
                <a href="#" class="btn btn-outline-warning me-2" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-counter" class="badge bg-light text-dark ms-1">0</span>
                </a>

                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-warning dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-1"></i> Hola, <?php echo htmlspecialchars(explode(' ', $_SESSION['nombre_usuario'])[0]); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="perfil.php">
                                <i class="fas fa-user-edit me-2"></i> Editar Perfil
                            </a></li>
                            <?php if ($_SESSION['rol_usuario'] == 'administrador'): ?>
                                <li><a class="dropdown-item" href="admin/index.php">
                                    <i class="fas fa-tachometer-alt me-2"></i> Panel Admin
                                </a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning">
                        <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="modal fade" id="cartModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header border-warning">
        <h5 class="modal-title text-warning"><i class="fas fa-shopping-cart me-2"></i> Mi Carrito</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="cart-items-container">
            <p class="text-center">Tu carrito está vacío.</p>
        </div>
        <hr class="border-warning">
        <h4 class="text-end">Total: <span id="cart-total" class="text-warning">$0.00</span></h4>
      </div>
      <div class="modal-footer border-warning">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Seguir comprando</button>
        <button type="button" class="btn btn-warning" id="btn-checkout">Confirmar Pedido</button>
      </div>
    </div>
  </div>
</div>