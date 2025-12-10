<?php

include 'includes/admin_header.php'; 

try {
    $total_usuarios = $pdo->query("SELECT COUNT(id) FROM usuarios")->fetchColumn();
    $total_paquetes = $pdo->query("SELECT COUNT(id) FROM paquetes")->fetchColumn();
    $total_reservas = $pdo->query("SELECT COUNT(id) FROM reservas")->fetchColumn();
    $reseñas_pendientes = $pdo->query("SELECT COUNT(id) FROM reseñas WHERE aprobada = 0")->fetchColumn();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error al cargar estadísticas.</div>";
}
?>

<h1 class="display-4 text-warning" data-aos="fade-down">Dashboard</h1>
<p class="lead text-secondary" data-aos="fade-down" data-aos-delay="100">
    Bienvenido, <?php echo $admin_nombre; ?>. Aquí tienes un resumen del sistema.
</p>

<hr class="border-warning">

<div class="row g-4 mt-4">
    
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card bg-dark border-secondary h-100">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-warning mb-3"></i>
                <h4 class="card-title text-warning"><?php echo $total_usuarios ?? 0; ?></h4>
                <p class="card-text text-light">Usuarios Registrados</p>
                <a href="usuarios.php" class="btn btn-outline-warning">Gestionar</a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card bg-dark border-secondary h-100">
            <div class="card-body text-center">
                <i class="fas fa-box-open fa-3x text-warning mb-3"></i>
                <h4 class="card-title text-warning"><?php echo $total_paquetes ?? 0; ?></h4>
                <p class="card-text text-light">Paquetes Activos</p>
                <a href="paquetes.php" class="btn btn-outline-warning">Gestionar</a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="card bg-dark border-secondary h-100">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-3x text-warning mb-3"></i>
                <h4 class="card-title text-warning"><?php echo $total_reservas ?? 0; ?></h4>
                <p class="card-text text-light">Reservas Totales</p>
                <a href="reservas.php" class="btn btn-outline-warning">Gestionar</a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="card bg-dark <?php echo ($reseñas_pendientes > 0) ? 'border-danger' : 'border-secondary'; ?> h-100">
            <div class="card-body text-center">
                <i class="fas fa-star-half-alt fa-3x <?php echo ($reseñas_pendientes > 0) ? 'text-danger' : 'text-warning'; ?> mb-3"></i>
                <h4 class="card-title <?php echo ($reseñas_pendientes > 0) ? 'text-danger' : 'text-warning'; ?>"><?php echo $reseñas_pendientes ?? 0; ?></h4>
                <p class="card-text text-light">Reseñas Pendientes</p>
                <a href="reseñas.php" class="btn <?php echo ($reseñas_pendientes > 0) ? 'btn-danger' : 'btn-outline-warning'; ?>">Gestionar</a>
            </div>
        </div>
    </div>
    
</div>

<?php
include 'includes/admin_footer.php';
?>