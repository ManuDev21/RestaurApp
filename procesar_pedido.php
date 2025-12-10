<?php
// procesar_pedido.php
include 'includes/conexion.php'; // Incluye $pdo

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// 1. Verificar si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode([
        'status' => 'auth_required',
        'message' => 'Debes iniciar sesión para confirmar tu pedido.'
    ]);
    exit;
}

// 2. Recibir y decodificar el carrito
$carrito_json = $_POST['carrito'] ?? '{}';
$carrito = json_decode($carrito_json, true);

if (empty($carrito)) {
    echo json_encode(['status' => 'error', 'message' => 'El carrito está vacío.']);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$total_pedido_calculado = 0;

try {
    // 3. Iniciar Transacción (CRÍTICO)
    // Esto asegura que si algo falla (ej. detalle_pedidos),
    // no se cree el pedido principal (pedidos).
    $pdo->beginTransaction();

    // 4. Calcular el total del lado del servidor
    // (Por seguridad, no confiamos en el total del cliente)
    
    // Preparamos una consulta para obtener precios reales de la BBDD
    $ids = array_keys($carrito);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt_precios = $pdo->prepare("SELECT id, precio FROM paquetes WHERE id IN ($placeholders)");
    $stmt_precios->execute($ids);
    $precios_reales = $stmt_precios->fetchAll(PDO::FETCH_KEY_PAIR); // [id => precio]

    $items_para_detalle = [];

    foreach ($carrito as $id_paquete => $item) {
        if (!isset($precios_reales[$id_paquete])) {
            // El producto no existe o no está disponible
            throw new Exception("El producto '{$item['nombre']}' no está disponible.");
        }
        
        $precio_real = $precios_reales[$id_paquete];
        $cantidad = (int)$item['cantidad'];
        $total_item = $precio_real * $cantidad;
        
        $total_pedido_calculado += $total_item;
        
        // Guardar para el INSERT de detalle
        $items_para_detalle[] = [
            'id_paquete' => $id_paquete,
            'cantidad' => $cantidad,
            'precio_unitario' => $precio_real
        ];
    }

    // 5. Insertar la cabecera del pedido
    $stmt_pedido = $pdo->prepare("INSERT INTO pedidos (id_usuario, total, estado) VALUES (?, ?, 'pendiente')");
    $stmt_pedido->execute([$id_usuario, $total_pedido_calculado]);
    
    // 6. Obtener el ID del pedido recién creado
    $id_pedido = $pdo->lastInsertId();

    // 7. Insertar los detalles del pedido
    $stmt_detalle = $pdo->prepare(
        "INSERT INTO detalle_pedidos (id_pedido, id_paquete, cantidad, precio_unitario) 
         VALUES (?, ?, ?, ?)"
    );

    foreach ($items_para_detalle as $item) {
        $stmt_detalle->execute([
            $id_pedido,
            $item['id_paquete'],
            $item['cantidad'],
            $item['precio_unitario']
        ]);
    }

    // 8. Si todo salió bien, confirmar la transacción
    $pdo->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Tu pedido ha sido registrado con éxito. ID de Pedido: ' . $id_pedido
    ]);

} catch (Exception $e) {
    // 9. Si algo falló, revertir la transacción
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al procesar el pedido: ' . $e->getMessage()
    ]);
}
?>