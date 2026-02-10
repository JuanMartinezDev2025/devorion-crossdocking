<?php
header('Content-Type: application/json');
include("../../config/database.php");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$codart = $_GET['codigo'] ?? '';
$codlot = $_GET['lote'] ?? '';

if (!$codart || !$codlot) {
    echo json_encode(['error' => 'Faltan parámetros']);
    exit;
}

// Consulta stock_calidad desde PRODUCCIÓN (pharex_orion)
$stmt = $mysqli_prod->prepare("
    SELECT s.*
    FROM stock_calidad s
    WHERE s.codart = ? AND s.codlot = ?
");
$stmt->bind_param("ss", $codart, $codlot);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['error' => 'No encontrado en stock_calidad', 'codart' => $codart, 'codlot' => $codlot]);
    exit;
}

$ubicaciones = [];
while ($row = $result->fetch_assoc()) {
    // Lógica: obtener estado por prefijo y tipo por sufijo del campo bloqueos
    $bloqueos = $row['bloqueos'];
    $len = strlen($bloqueos);

    // Caso especial: si el bloqueo empieza por '1', solo buscar tipo
    if (substr($bloqueos, 0, 1) === '1') {
        $stmt_tipo = $mysqli->prepare("SELECT cdescripcion as descripcion, color FROM colores_tipo_producto WHERE calificacion = ?");
        $stmt_tipo->bind_param("s", $bloqueos);
        $stmt_tipo->execute();
        $tipo_result = $stmt_tipo->get_result();
        $tipo_data = $tipo_result->fetch_assoc();

        $row['estado_descripcion'] = null;
        $row['estado_color'] = null;
        $row['tipo_categoria'] = $tipo_data['descripcion'] ?? null;
        $row['tipo_color'] = $tipo_data['color'] ?? null;
    } else {
   
    // Estado: prefijo (primeros 2 dígitos + ceros)
    $estado_prefijo = substr($bloqueos, 0, 2) . str_repeat('0', $len - 2);
    $stmt_estado = $mysqli->prepare("SELECT descripcion, color FROM color_estado_calidad WHERE calificacion = ?");
    $stmt_estado->bind_param("s", $estado_prefijo);
    $stmt_estado->execute();
    $estado_result = $stmt_estado->get_result();
    $estado_data = $estado_result->fetch_assoc();

    // Tipo: sufijo (ceros + últimos 2 dígitos)
    $tipo_sufijo = str_repeat('0', $len - 2) . substr($bloqueos, -2);
    $stmt_tipo = $mysqli->prepare("SELECT cdescripcion as descripcion, color FROM colores_tipo_producto WHERE calificacion = ?");
    $stmt_tipo->bind_param("s", $tipo_sufijo);
    $stmt_tipo->execute();
    $tipo_result = $stmt_tipo->get_result();
    $tipo_data = $tipo_result->fetch_assoc();

    $row['estado_descripcion'] = $estado_data['descripcion'] ?? null;
    $row['estado_color'] = $estado_data['color'] ?? null;
    $row['tipo_categoria'] = $tipo_data['descripcion'] ?? null;
    $row['tipo_color'] = $tipo_data['color'] ?? null;
 }
    $ubicaciones[] = $row;
}
if (count($ubicaciones) > 1) {
    echo json_encode([
        'multiple' => true,
        'producto' => [
            'coddiv' => $ubicaciones[0]['coddiv'],
            'desdiv' => $ubicaciones[0]['desdiv'],
            'codart' => $ubicaciones[0]['codart'],
            'desart' => $ubicaciones[0]['desart'],
            'tipoart' => $ubicaciones[0]['tipoart'],
        ],
        'ubicaciones' => $ubicaciones
    ]);
} else if (count($ubicaciones) === 1) {
    echo json_encode($ubicaciones[0]);
} else {
    echo json_encode(['error' => 'No encontrado']);
}
?>