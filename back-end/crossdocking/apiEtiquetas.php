<?php
header('Content-Type: application/json');
include('../../config/database.php');
include('../../config/funciones.php');

// Recibir el pedido por GET o POST
$numero_pedido = $_GET['pedido'] ?? '';
$accion = $_GET['accion'] ?? 'consultar'; // Puede ser 'consultar' o 'actualizar'

// Usuario que realiza la acción (puedes cambiar esto por sesión u otro método)
$user = 'SISTEMA_API';



// 🔵 Función 1: Obtener bultos por pedido
function getBultosPorPedido($mysqli, $pedido) {
    $stmt = $mysqli->prepare("
        SELECT id, pedido, guia, cliente, id_volumetria, id_caja, peso, usuario, 
               ship_to, cliente, direccion, ciudad_destino, remesa,
               (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = ?) AS total_bultos
        FROM bultos_crossdocking
        INNER JOIN pedidos_crossdocking ON pedido = doc_comer
        WHERE pedido = ?
    ");
    $stmt->bind_param("ss", $pedido, $pedido);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'No se encontraron bultos para el pedido.'];
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return ['success' => true, 'data' => $data];
}

// 🔵 Función 2: Obtener bultos en estado "FINALIZADO SIN IMPRESIÓN"
function getBultosFinalizadosSinImpresion($mysqli) {
    $stmt = $mysqli->prepare("
        SELECT id, pedido, guia, cliente, id_volumetria, id_caja, peso, usuario, 
               ship_to, cliente, direccion, ciudad_destino, remesa, 
               (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = doc_comer) AS total_bultos, 
               tipo_servicio
        FROM bultos_crossdocking
        INNER JOIN pedidos_crossdocking ON pedido = doc_comer
        WHERE estado = 'FINALIZADO SIN IMPRESIÓN'
        ORDER BY pedido, id
    ");
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'No se encontraron bultos en estado FINALIZADO SIN IMPRESIÓN.'];
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return ['success' => true, 'data' => $data];
}

// 🔵 Función 3: Actualizar estado del pedido según tipo de servicio
function actualizarEstadoPedido($mysqli, $pedido, $user) {

    // Primero traemos el tipo de servicio del pedido
    $stmt = $mysqli->prepare("
        SELECT tipo_servicio 
        FROM pedidos_crossdocking 
        WHERE doc_comer = ?
    ");
    $stmt->bind_param('s', $pedido);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'Pedido no encontrado.'];
    }

    $row = $result->fetch_assoc();
    $tipo_servicio = $row['tipo_servicio'];

    // Definir el nuevo estado
    $nuevo_estado = ($tipo_servicio === 'DEDICADO') ? 'PENDIENTE POR DESPACHAR' : 'ETIQUETAS IMPRESAS';

    // Actualizar estado
    $stmt_estado = $mysqli->prepare("
        UPDATE pedidos_crossdocking SET estado = ? WHERE doc_comer = ?
    ");
    $stmt_estado->bind_param('ss', $nuevo_estado, $pedido);

    if ($stmt_estado->execute()) {
        $stmt_estado->close();

        // Registrar en el tracking
        registrarTrackingEstado($mysqli, $pedido, $user, $nuevo_estado);

        return ['success' => true, 'message' => 'Estado actualizado correctamente.', 'nuevo_estado' => $nuevo_estado];
    } else {
        $stmt_estado->close();
        return ['success' => false, 'message' => 'No se pudo actualizar el estado.'];
    }
}

// ✅ Lógica principal según la acción solicitada

if ($accion === 'consultar') {
    if (!empty($numero_pedido)) {
        $respuesta = getBultosPorPedido($mysqli, $numero_pedido);
    } else {
        $respuesta = getBultosFinalizadosSinImpresion($mysqli);
    }
} elseif ($accion === 'actualizar') {
    if (!empty($numero_pedido)) {
        $respuesta = actualizarEstadoPedido($mysqli, $numero_pedido, $user);
    } else {
        $respuesta = ['success' => false, 'message' => 'Debe proporcionar el número de pedido para actualizar.'];
    }
} else {
    $respuesta = ['success' => false, 'message' => 'Acción no válida.'];
}

echo json_encode($respuesta);
?>
