<?php

include("../../config/database.php");
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    $id_pedido = $_GET['id_pedido'];
    $sql = "SELECT * FROM tmp_logitrack WHERE codigo_pedido = '$id_pedido'";

    $result = $mysqli->query($sql);
    $resultarray = array();

    foreach($result as $key){
        $resultarray[] = $key;
    }

    echo $json = json_encode($resultarray);
}