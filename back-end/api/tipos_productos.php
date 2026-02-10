<?php
header('Content-Type: application/json');
include("../../config/database.php");

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion === 'listar') {
    $res = $mysqli->query("SELECT tipoart, calificacion, cdescripcion, color FROM colores_tipo_producto");
    $tipos = [];
    while ($row = $res->fetch_assoc()) {
        $tipos[] = $row;
    }
    echo json_encode($tipos);
    exit;
}

if ($accion === 'actualizar') {
    $tipoart = $_POST['tipoart'];
    $calificacion = $_POST['calificacion'];
    $cdescripcion = $_POST['cdescripcion'];
    $color = $_POST['color'];
    $stmt = $mysqli->prepare("UPDATE colores_tipo_producto SET calificacion=?, cdescripcion=?, color=? WHERE tipoart=?");
    $stmt->bind_param("ssss", $calificacion, $cdescripcion, $color, $tipoart);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}
if ($accion === 'eliminar') {
    $tipoart = $_POST['tipoart'];
    $stmt = $mysqli->prepare("DELETE FROM colores_tipo_producto WHERE tipoart=?");
    $stmt->bind_param("s", $tipoart);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

if ($accion === 'agregar') {
    $tipoart = $_POST['tipoart'];
    $calificacion = $_POST['calificacion'];
    $cdescripcion = $_POST['cdescripcion'];
    $color = $_POST['color'];
    $stmt = $mysqli->prepare("INSERT INTO colores_tipo_producto (tipoart, calificacion, cdescripcion, color) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $tipoart, $calificacion, $cdescripcion, $color);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Acción no válida']);