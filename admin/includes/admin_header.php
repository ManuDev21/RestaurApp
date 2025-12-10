<?php
// admin/includes/admin_header.php

// 1. Iniciar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. CONTROL DE ACCESO (CRÍTICO)
// Verificar si el usuario está logueado Y si es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] != 'administrador') {
    // Si no cumple, redirigir al login (fuera de la carpeta admin)
    header('Location: ../login.php');
    exit;
}

// 3. Incluir la cabecera principal (para los CDNs)
include_once '../includes/header.php';

// 4. Incluir la conexión
include_once '../includes/conexion.php';

// Variable para el nombre del admin
$admin_nombre = htmlspecialchars(explode(' ', $_SESSION['nombre_usuario'])[0]);
?>
<link rel="stylesheet" href="../assets/css/admin.css">

<body class="bg-dark text-light">
    
<div class="d-flex" id="adminWrapper">

    <nav id="adminSidebar" class="bg-black text-light p-3 d-flex flex-column">
        <div>
            <a class="navbar-brand fs-4 text-warning mb-4 d-block" href="index.php">
                <i class="fas fa-shield-alt"></i> Admin Panel
            </a>
            
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="index.php" class="nav-link text-light">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="paquetes.php" class="nav-link text-light">
                        <i class="fas fa-box-open me-2"></i> Paquetes
                    </a>
                </li>
                <li>
                    <a href="reservas.php" class="nav-link text-light">
                        <i class="fas fa-calendar-check me-2"></i> Reservas
                    </a>
                </li>
                <li>
                    <a href="reseñas.php" class="nav-link text-light">
                        <i class="fas fa-star me-2"></i> Reseñas
                    </a>
                </li>
                <li>
                    <a href="blog.php" class="nav-link text-light">
                        <i class="fas fa-newspaper me-2"></i> Blog
                    </a>
                </li>
                <li>
                    <a href="usuarios.php" class="nav-link text-light">
                        <i class="fas fa-users me-2"></i> Usuarios
                    </a>
                </li>
            </ul>
        </div>
        
        <hr class="border-secondary">
        
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle fs-3 me-2"></i>
                <strong><?php echo $admin_nombre; ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="../perfil.php">Ver Perfil</a></li>
                <li><a class="dropdown-item" href="../index.php">Ver Sitio</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <main id="adminContent" class="p-4">
        <button class="btn btn-warning d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i> Menú
        </button>