<?php

include("../../config/database.php");
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    $remesa = $_GET['remesa'];

    $file_data= "http://129.146.151.238/orion/solistica.php?guias=$remesa";
    $data_pedidos = file_get_contents($file_data);
    $pedidos = json_decode($data_pedidos,true);

    $sql="SELECT * FROM bultos_pedido_cab WHERE remesa = '$remesa'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    $sql1="SELECT * FROM tmp_solistica WHERE guia = '$remesa'";
    $result1=$mysqli->query($sql1);
    $resultarray1 = array();
    foreach($result1 as $key1){
        $resultarray1[] = $key1;
    }

    $json = array(
        'fecha_integracion' => $resultarray[0]['fecha_integracion'],
        'base_datos' => $pedidos,
        'estado'=> $resultarray1[0]['estado'],
        'respuesta'=> $resultarray1[0]['respuesta'],
    );

    echo json_encode($json);
}