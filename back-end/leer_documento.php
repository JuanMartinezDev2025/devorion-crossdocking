<?php

include "../config/database.php";
require_once '../lib/PHPExcel/Classes/PHPExcel.php';
include "clientes/funciones_verificar.php";

$cliente = $_POST['cliente'];
$bodega = $_POST['bodega'];

// --------------------------------------------------------------------
// $ftp_server = "129.146.151.214";

// Ruta local del archivo que deseas enviar
$dir_subida = 'Archivos/';
$nombre_archivo = basename($_FILES['archivo']['name']);
$fichero_subido = $dir_subida . basename($_FILES['archivo']['name']);
move_uploaded_file($_FILES['archivo']['tmp_name'], $fichero_subido);

$archivo = "$fichero_subido";
$inputFileType = PHPExcel_IOFactory::identify($archivo);
$objReader = PHPExcel_IOFactory::createReader($inputFileType);
$objPHPExcel = $objReader->load($archivo);
$sheet = $objPHPExcel->getSheet(0);
$highestRow = $sheet->getHighestRow();
$highestColumn = $sheet->getHighestColumn();

$sql = "SELECT * FROM clientes WHERE id = '$cliente'";
$result = $mysqli->query($sql);
foreach ($result as $key) {
    $resultArray = $key['clase'];
}

include $resultArray;
