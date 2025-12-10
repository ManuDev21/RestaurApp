<?php
// procesar_reserva.php
include 'includes/conexion.php';
header('Content-Type: application/json');

// Recibir datos POST
$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$fecha = $_POST['fecha'] ?? '';
$hora = $_POST['hora'] ?? '';
$personas = $_POST['personas'] ?? 0;
$tipo_evento = $_POST['tipo_evento'] ?? '';

// Validaciones
if (empty($nombre) || empty($correo) || empty($fecha) || empty($hora) || empty($personas)) {
    echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios.']);
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'El formato del correo no es válido.']);
    exit;
}

try {
    // Insertar la reserva en la base de datos
    $stmt = $pdo->prepare(
        "INSERT INTO reservas (nombre, correo, telefono, fecha, hora, personas, tipo_evento) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    
    $stmt->execute([
        $nombre, 
        $correo, 
        $telefono, 
        $fecha, 
        $hora, 
        (int)$personas, 
        $tipo_evento
    ]);

    // Enviar respuesta exitosa
    echo json_encode([
        'status' => 'success', 
        'message' => 'Tu solicitud de reserva ha sido enviada. Te contactaremos pronto para confirmar.'
    ]);

} catch (PDOException $e) {
    // Manejo de errores de la base de datos
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>