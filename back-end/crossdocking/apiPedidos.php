<?php
header('Content-Type: application/json');

include('../../config/database.php');

// 1️⃣ Obtener parámetro
$codigo_pedido = $_GET['pedido'] ?? '';

$where = '';

if (!empty($codigo_pedido)) {
    $codigo_pedido = $mysqli->real_escape_string($codigo_pedido);
    $where = " WHERE p.doc_comer LIKE '%$codigo_pedido%' ";
}

// 2️⃣ Armar la consulta
$sql = "
    SELECT 
        p.doc_comer, 
        p.remesa, 
        p.fe_creac, 
        p.cliente, 
        p.direccion, 
        p.ciudad_destino,
        (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 2) as frio,
        (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 1) as seco,
        p.estado
    FROM pedidos_crossdocking p
    $where
    ORDER BY p.fe_creac DESC
";

$result = $mysqli->query($sql);

$datos = [];

while ($row = $result->fetch_assoc()) {
    $datos[] = $row;
}

// 3️⃣ Devolver en JSON
echo json_encode([
    'success' => true,
    'data' => $datos
]);

?>