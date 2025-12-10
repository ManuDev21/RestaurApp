<?php

include '../includes/conexion.php';
header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['rol_usuario']) || $_SESSION['rol_usuario'] != 'administrador') {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado.']);
    exit;
}

$action = $_REQUEST['action'] ?? '';
$upload_dir = '../assets/img/blog/'; 

try {
    switch ($action) {
        
        case 'read':
            $stmt = $pdo->query("SELECT id, titulo, imagen, fecha FROM blog ORDER BY fecha DESC");
            echo json_encode($stmt->fetchAll());
            break;

        case 'get_one':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("SELECT * FROM blog WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch());
            break;

        case 'save':
            $id = $_POST['id_blog'];
            $titulo = $_POST['titulo'];
            $descripcion = $_POST['descripcion'];
            
            $imagen_nombre = '';

            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                if ($id != '0') {
                    $stmt_img_ant = $pdo->prepare("SELECT imagen FROM blog WHERE id = ?");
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
                $stmt = $pdo->prepare("INSERT INTO blog (titulo, descripcion, imagen) VALUES (?, ?, ?)");
                $stmt->execute([$titulo, $descripcion, $imagen_nombre]);
                echo json_encode(['status' => 'success', 'message' => 'Entrada creada.']);
            } else {
                $sql = "UPDATE blog SET titulo = ?, descripcion = ?";
                $params = [$titulo, $descripcion];
                
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                    $sql .= ", imagen = ?";
                    $params[] = $imagen_nombre;
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                echo json_encode(['status' => 'success', 'message' => 'Entrada actualizada.']);
            }
            break;

        case 'delete':
            $id = $_POST['id'];
            $stmt_img = $pdo->prepare("SELECT imagen FROM blog WHERE id = ?");
            $stmt_img->execute([$id]);
            $img = $stmt_img->fetchColumn();
            if ($img && file_exists($upload_dir . $img)) {
                unlink($upload_dir . $img);
            }
            $stmt = $pdo->prepare("DELETE FROM blog WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'Entrada eliminada.']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Acción no válida.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error BBDD: ' . $e->getMessage()]);
}
?>