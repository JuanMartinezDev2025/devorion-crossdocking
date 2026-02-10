<?php
include("../config/database.php");
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    $cod_ped = $_GET['cod_ped'];
    $nit = $_GET['nit'];

    $sql = "SELECT * FROM pedidos_verificador WHERE NRO_PEDIDO_CTE = '$cod_ped' AND NIT = '$nit'";
    $result = $mysqli->query($sql);
    $resultarray[] = array();
    $sumaTotal = 0;
    foreach ($result as $key) {
        $sumaTotal += $key['CANTIDAD']*$key['VR_UNITARIO'];
    }
    echo $sumaTotal;
}
