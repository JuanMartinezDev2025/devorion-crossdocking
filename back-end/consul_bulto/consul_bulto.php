<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

if ($metodo == 'GET') {

    if (isset($_GET['bulto'])) {
        $bulto = $_GET['bulto'];

        $sql_bulto = "SELECT * FROM bultos_verifica WHERE codbulto = '$bulto'";
        $result = $mysqli->query($sql_bulto);
        $resultarray = array();
        foreach($result as $key){
            $resultarray[] = $key;
        }

        echo $json = json_encode($resultarray);
    }
}

if ($metodo == 'POST') {
}

if ($metodo == 'PUT') {
}

if ($metodo == 'DELETE') {
}
