<?php
header('Content-Type: application/json');
include('../../config/database.php');

// Leer filtros opcionales
$pedido = $_GET['pedido'] ?? '';
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';
$estado = $_GET['estado'] ?? '';

// Construir WHERE dinámico
$where = "WHERE 1=1";
$params = [];
$types = "";

// Pedido
if (!empty($pedido)) {
    $where .= " AND p.doc_comer LIKE ?";
    $params[] = "%" . $pedido . "%";
    $types .= "s";
}

// Fecha desde/hasta
if (!empty($fecha_desde) && !empty($fecha_hasta)) {
    $where .= " AND p.fe_creac BETWEEN ? AND ?";
    $params[] = $fecha_desde;
    $params[] = $fecha_hasta;
    $types .= "ss";
} elseif (!empty($fecha_desde)) {
    $where .= " AND p.fe_creac >= ?";
    $params[] = $fecha_desde;
    $types .= "s";
} elseif (!empty($fecha_hasta)) {
    $where .= " AND p.fe_creac <= ?";
    $params[] = $fecha_hasta;
    $types .= "s";
}

// Estado
if (!empty($estado)) {
    $where .= " AND p.estado = ?";
    $params[] = $estado;
    $types .= "s";
}

// Query principal
$sql = "
    SELECT p.doc_comer, p.remesa, p.fe_creac, p.cliente, p.direccion, p.ciudad_destino, 
           (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 2) as frio,
           (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 1) as seco,
           p.estado, p.tipo_servicio
    FROM pedidos_crossdocking p
    $where
    ORDER BY p.fe_creac DESC
";

$stmt = $mysqli->prepare($sql);

// Asociar parámetros si existen
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$datos = [];
while ($row = $result->fetch_assoc()) {
    $datos[] = $row;
}

// Respuesta
echo json_encode([
    'success' => true,
    'data' => $datos
]);

?>
