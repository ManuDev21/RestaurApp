<?php
// admin/procesar_usuarios.php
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
            $stmt = $pdo->query("SELECT id, nombre_completo, email, telefono, direccion, rol FROM usuarios ORDER BY nombre_completo ASC");
            echo json_encode($stmt->fetchAll());
            break;

        case 'get_one':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("SELECT id, nombre_completo, email, telefono, direccion, rol FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch());
            break;

        case 'save':
            $id = $_POST['id_usuario'];
            $nombre = $_POST['nombre_completo'];
            $email = $_POST['email'];
            $contrasena = $_POST['contrasena'];
            $telefono = $_POST['telefono'];
            $direccion = $_POST['direccion'];
            $rol = $_POST['rol'];

            // Verificar si el email ya existe (en creación o si se cambia)
            $stmt_email = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt_email->execute([$email, $id]);
            if ($stmt_email->fetch()) {
                throw new Exception('El correo electrónico ya está en uso por otro usuario.');
            }

            if ($id == '0') {
                // Crear Nuevo
                if (empty($contrasena)) throw new Exception('La contraseña es obligatoria para nuevos usuarios.');
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_completo, email, contrasena, telefono, direccion, rol) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $email, $hash, $telefono, $direccion, $rol]);
                echo json_encode(['status' => 'success', 'message' => 'Usuario creado.']);
            } else {
                // Actualizar
                $sql = "UPDATE usuarios SET nombre_completo = ?, email = ?, telefono = ?, direccion = ?, rol = ?";
                $params = [$nombre, $email, $telefono, $direccion, $rol];
                
                // Solo actualizar contraseña si se proporcionó una nueva
                if (!empty($contrasena)) {
                    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                    $sql .= ", contrasena = ?";
                    $params[] = $hash;
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                echo json_encode(['status' => 'success', 'message' => 'Usuario actualizado.']);
            }
            break;

        case 'delete':
            $id = $_POST['id'];
            
            // Seguridad: No permitir auto-eliminación
            if ($id == $_SESSION['id_usuario']) {
                throw new Exception('No puedes eliminar tu propia cuenta de administrador.');
            }
            
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Usuario eliminado.']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Acción no válida.']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>