<?php
// procesar_login.php
include 'includes/conexion.php'; // Incluye $pdo

// Iniciar sesión para almacenar las variables
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Recibir datos POST
$email = $_POST['email'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($email) || empty($contrasena)) {
    echo json_encode(['status' => 'error', 'message' => 'Correo y contraseña son obligatorios.']);
    exit;
}

try {
    // 1. Buscar al usuario por email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    // 2. Verificar si el usuario existe y la contraseña es correcta
    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
        
        // 3. Contraseña correcta: Iniciar sesión
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nombre_usuario'] = $usuario['nombre_completo'];
        $_SESSION['rol_usuario'] = $usuario['rol'];
        
        // 4. Enviar respuesta exitosa
        echo json_encode([
            'status' => 'success', 
            'message' => 'Inicio de sesión correcto.',
            'rol' => $usuario['rol'] // Para que JS decida a dónde redirigir
        ]);

    } else {
        // 5. Datos incorrectos
        echo json_encode(['status' => 'error', 'message' => 'Correo o contraseña incorrectos.']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>