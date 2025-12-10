<?php
// admin/procesar_paquetes.php
include '../includes/conexion.php';
header('Content-Type: application/json');

// Verificar sesión de admin (importante para todos los procesadores)
session_start();
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] != 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado.']);
    exit;
}

$action = $_REQUEST['action'] ?? '';
$upload_dir = '../assets/img/paquetes/';

try {
    switch ($action) {
        
        case 'read':
            $stmt = $pdo->query("SELECT * FROM paquetes ORDER BY id DESC");
            $data = $stmt->fetchAll();
            echo json_encode($data);
            break;

        case 'get_one':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("SELECT * FROM paquetes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch());
            break;

        case 'save': // Acción unificada para 'create' y 'update'
            $id = $_POST['id_paquete'];
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            
            $imagen_nombre = $_POST['imagen_actual'] ?? ''; // Campo oculto si es necesario

            // Manejo de la subida de imagen
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                // Si se sube una imagen nueva, borrar la anterior (si existe)
                if ($id != '0') {
                    $stmt_img_ant = $pdo->prepare("SELECT imagen FROM paquetes WHERE id = ?");
                    $stmt_img_ant->execute([$id]);
                    $img_ant = $stmt_img_ant->fetchColumn();
                    if ($img_ant && file_exists($upload_dir . $img_ant)) {
                        unlink($upload_dir . $img_ant);
                    }
                }
                
                $imagen_nombre = time() . '_' . basename($_FILES['imagen']['name']);
                move_uploaded_file($_FILES['imagen']['tmp_name'], $upload_dir . $imagen_nombre);
            }

            if ($id == '0') {
                // Crear Nuevo
                $stmt = $pdo->prepare("INSERT INTO paquetes (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $precio, $imagen_nombre]);
                echo json_encode(['status' => 'success', 'message' => 'Paquete creado con éxito.']);
            } else {
                // Actualizar
                $sql = "UPDATE paquetes SET nombre = ?, descripcion = ?, precio = ?";
                $params = [$nombre, $descripcion, $precio];
                
                // Solo actualizar la imagen si se subió una nueva
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                    $sql .= ", imagen = ?";
                    $params[] = $imagen_nombre;
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                echo json_encode(['status' => 'success', 'message' => 'Paquete actualizado con éxito.']);
            }
            break;

        case 'delete':
            $id = $_POST['id'];
            
            // Borrar la imagen del servidor primero
            $stmt_img = $pdo->prepare("SELECT imagen FROM paquetes WHERE id = ?");
            $stmt_img->execute([$id]);
            $img = $stmt_img->fetchColumn();
            if ($img && file_exists($upload_dir . $img)) {
                unlink($upload_dir . $img);
            }
            
            // Borrar de la BBDD
            $stmt = $pdo->prepare("DELETE FROM paquetes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Paquete eliminado.']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Acción no válida.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error BBDD: ' . $e->getMessage()]);
}
?>