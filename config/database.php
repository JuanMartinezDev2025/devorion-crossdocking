<?php
// Conexión a desarrollo para tablas 

// Conexión a desarrollo para tablas 
$server   = "localhost";        // Cambiar de 92.112.184.60 a localhost
$username = "root";
$password = "";                 // Sin contraseña en XAMPP local
$database = "pharex_devorion";

$mysqli = new mysqli($server, $username, $password, $database);

if ($mysqli->connect_error) {
    die('error'.$mysqli->connect_error);
}

/*
// Conexión a producción para stock_calidad
$server_prod   = "localhost";
$username_prod = "root";
$password_prod = "Logvps2024*";
$database_prod = "pharex_orion";

$mysqli_prod = new mysqli($server_prod, $username_prod, $password_prod, $database_prod);

if ($mysqli_prod->connect_error) {
    die('error conexión producción: '.$mysqli_prod->connect_error);
}
?>
*/ 