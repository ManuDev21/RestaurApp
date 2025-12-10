<?php
// procesar_reseña.php
include 'includes/conexion.php';
header('Content-Type: application/json');

$nombre = $_POST['nombre'] ?? 'Anónimo';
$calificacion = $_POST['calificacion'] ?? 0;
$comentario = $_POST['comentario'] ?? '';

if ($calificacion == 0 || empty($comentario)) {
    echo json_encode(['status' => 'error', 'message' => 'La calificación y el comentario son obligatorios.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO reseñas (nombre, calificacion, comentario, aprobada) VALUES (?, ?, ?, 0)");
    $stmt->execute([$nombre, $calificacion, $comentario]);
    echo json_encode(['status' => 'success']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de base de datos.']);
}
?>