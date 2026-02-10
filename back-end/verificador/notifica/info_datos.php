<?php
include '../../../config/database.php';

// Consulta los correos según  la división 
$select_div = mysqli_query($mysqli, "SELECT correo FROM `usuarios` WHERE division = '0035'");
$row = mysqli_fetch_assoc($select_div); // Obtiene la primera fila como array asociativo
var_dump($row['correo']);
?>