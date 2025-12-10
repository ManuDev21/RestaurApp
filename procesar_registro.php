<?php
// procesar_registro.php
include 'includes/conexion.php'; // Incluye la conexión PDO $pdo

// Definir el tipo de respuesta como JSON
header('Content-Type: application/json');

// Recibir datos POST
$nombre_completo = $_POST['nombre_completo'] ?? '';
$email = $_POST['email'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';

// Validaciones básicas (se deben complementar en el front-end)
if (empty($nombre_completo) || empty($email) || empty($contrasena)) {
    echo json_encode(['status' => 'error', 'message' => 'Todos los campos marcados son obligatorios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'El formato del correo no es válido.']);
    exit;
}

// 1. Verificar si el email ya existe
try {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'El correo electrónico ya está registrado.']);
        exit;
    }

    // 2. Encriptar la contraseña
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // 3. Insertar el nuevo usuario
    $stmt = $pdo->prepare(
        "INSERT INTO usuarios (nombre_completo, email, contrasena, telefono, direccion, rol) 
         VALUES (?, ?, ?, ?, ?, 'cliente')" // Rol 'cliente' por defecto
    );
    
    $stmt->execute([$nombre_completo, $email, $contrasena_hash, $telefono, $direccion]);

    // 4. Enviar respuesta exitosa
    echo json_encode(['status' => 'success', 'message' => '¡Registro exitoso! Ya puedes iniciar sesión.']);

} catch (PDOException $e) {
    // Manejo de errores de la base de datos
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>