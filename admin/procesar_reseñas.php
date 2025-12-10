<?php
// admin/procesar_reseñas.php
include '../includes/conexion.php';
header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] != 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado.']);
    exit;
}

$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        
        case 'read':
            $stmt = $pdo->query("SELECT * FROM reseñas ORDER BY aprobada ASC, fecha DESC");
            echo json_encode($stmt->fetchAll());
            break;

        case 'approve':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("UPDATE reseñas SET aprobada = 1 WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Reseña aprobada.']);
            break;
            
        case 'delete':
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM reseñas WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Reseña eliminada.']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Acción no válida.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error BBDD: ' . $e->getMessage()]);
}
?>