<?php
ini_set('display_errors', 1);
header('Content-Type: application/json');

include('../../config/database.php');

// 1️⃣ Recibir el pedido
$codigo_pedido = $_GET['pedido'] ?? '';

if (empty($codigo_pedido)) {
    echo json_encode([
        'success' => false,
        'message' => 'No se proporcionó un número de pedido.'
    ]);
    exit;
}

// 2️⃣ Buscar información general del pedido (igual exacto)
$stmt = $mysqli->prepare("
    SELECT doc_comer, remesa, fe_creac, cliente, direccion, ciudad_destino, tipo_servicio, estado, (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = doc_comer AND id_volumetria = 2) as frio,
        (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = doc_comer AND id_volumetria = 1) as seco
    FROM pedidos_crossdocking 
    WHERE doc_comer = ?
");
$stmt->bind_param('s', $codigo_pedido);
$stmt->execute();
$result = $stmt->get_result();

$pedido_info = $result->fetch_assoc();

if (!$pedido_info) {
    echo json_encode([
        'success' => false,
        'message' => 'Pedido no encontrado.'
    ]);
    exit;
}

// 3️⃣ Buscar el tracking del pedido (ordenado por id)
$stmt_tracking = $mysqli->prepare("
    SELECT id, fecha_hora, usuario, estado
    FROM tracking_pedidos_crossdocking
    WHERE numero_pedido = ?
    ORDER BY id ASC
");
$stmt_tracking->bind_param('s', $pedido_info['doc_comer']);
$stmt_tracking->execute();
$result_tracking = $stmt_tracking->get_result();

$tracking = [];
while ($row = $result_tracking->fetch_assoc()) {
    $tracking[] = $row;
}

// 4️⃣ Responder JSON
echo json_encode([
    'success' => true,
    'pedido' => $pedido_info,
    'tracking' => $tracking
]);
?>
