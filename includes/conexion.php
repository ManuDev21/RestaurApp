<?php
// includes/conexion.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'restaurapp_db'); 
define('DB_USER', 'root');         
define('DB_PASS', '');              

// Opciones de PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Crear la instancia de PDO
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", 
        DB_USER, 
        DB_PASS, 
        $options
    );
} catch (PDOException $e) {
    throw new PDOException("Error de conexión a la base de datos: " . $e->getMessage(), (int)$e->getCode());
}

?>