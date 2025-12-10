<?php
// logout.php

// Iniciar o reanudar la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Desvincular todas las variables de sesión
$_SESSION = array();

// 2. Borrar la cookie de sesión (si se está usando)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruir la sesión
session_destroy();

// 4. Redirigir al login
header("Location: login.php");
exit;
?>