<?php

header('Content-Type: application/json');
include("../../config/database.php");

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion === 'listar') {
    $res = $mysqli->query("SELECT id, descripcion, calificacion, color FROM color_estado_calidad");
    $estados = [];
    while ($row = $res->fetch_assoc()) {
        $estados[] = $row;
    }
    echo json_encode($estados);
    exit;
}

if ($accion === 'agregar') {
    $descripcion = $_POST['descripcion'];
    $calificacion = $_POST['calificacion'];
    $color = $_POST['color'];
    $stmt = $mysqli->prepare("INSERT INTO color_estado_calidad (descripcion, calificacion, color) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $descripcion, $calificacion, $color);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

if ($accion === 'editar') {
    $id = $_POST['id'];
    $descripcion = $_POST['descripcion'];
    $calificacion = $_POST['calificacion'];
    $color = $_POST['color'];
    $stmt = $mysqli->prepare("UPDATE color_estado_calidad SET descripcion=?, calificacion=?, color=? WHERE id=?");
    $stmt->bind_param("sssi", $descripcion, $calificacion, $color, $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

if ($accion === 'eliminar') {
    $id = $_POST['id'];
    $stmt = $mysqli->prepare("DELETE FROM color_estado_calidad WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['error' => 'Acción no válida']);