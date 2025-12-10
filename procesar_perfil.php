<?php
// procesar_perfil.php
include 'includes/conexion.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado.']);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        
        // --- CASO 1: Actualizar Datos Personales ---
        case 'update_data':
            $nombre = $_POST['nombre_completo'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';

            if (empty($nombre)) {
                throw new Exception('El nombre no puede estar vacío.');
            }

            $stmt = $pdo->prepare(
                "UPDATE usuarios SET nombre_completo = ?, telefono = ?, direccion = ? 
                 WHERE id = ?"
            );
            $stmt->execute([$nombre, $telefono, $direccion, $id_usuario]);
            
            // Actualizar el nombre en la sesión
            $_SESSION['nombre_usuario'] = $nombre;

            echo json_encode([
                'status' => 'success', 
                'message' => 'Datos actualizados correctamente.',
                'nuevo_nombre' => explode(' ', $nombre)[0] // Enviar primer nombre
            ]);
            break;

        // --- CASO 2: Actualizar Contraseña ---
        case 'update_password':
            $current_pass = $_POST['current_password'] ?? '';
            $new_pass = $_POST['new_password'] ?? '';

            // 1. Obtener contraseña actual de la BBDD
            $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
            $stmt->execute([$id_usuario]);
            $hash_db = $stmt->fetchColumn();

            // 2. Verificar contraseña actual
            if (password_verify($current_pass, $hash_db)) {
                // 3. Hashear y guardar la nueva contraseña
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $stmt_update = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
                $stmt_update->execute([$new_hash, $id_usuario]);
                
                echo json_encode(['status' => 'success', 'message' => 'Contraseña actualizada.']);
            } else {
                throw new Exception('La contraseña actual es incorrecta.');
            }
            break;

        // --- CASO 3: Eliminar Cuenta ---
        case 'delete_account':
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id_usuario]);

            // Destruir la sesión (logout)
            session_destroy();

            echo json_encode(['status' => 'success', 'message' => 'Cuenta eliminada.']);
            break;

        default:
            throw new Exception('Acción no válida.');
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>