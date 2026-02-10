<?php

include("../../config/database.php");

if(isset($_GET['cab_pedidos'])){
    $sql="SELECT * FROM xipcabpedidos WHERE STATUS = '100'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    echo json_encode($resultarray);
}

if(isset($_GET['lin_pedidos'])){
    $sql="SELECT * FROM xiplinpedidos WHERE STATUS = '100'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    echo json_encode($resultarray);
}


    // // $resultarray[] = $key;

    // //Cabecera de pedidos
    // $url = 'http://localhost/orion/back-end/api/registro_pedidos.php';
    // $postData = array(
    //     'ID_CAB_PEDIDO' => '22',
    //     'DIVISION' => '0091',
    //     'CONSECUTIVO' => '1',
    //     'CODPED' => 'R87032104',
    //     'SUPEDIDO' => 'R87032104',
    //     'CODCLI' => '91032435',
    //     'NIT' => '17',
    //     'DESCLI' => 'ISDIN COLOMBIA S.A.S.',
    //     'POBLACION' => '68276000-FLORIDABLAN',
    //     'DIRECCION' => 'Cra 6 # 42-19',
    //     'TELEFONO' => '1',
    //     'FECHA_PEDIDO' => '2460223',
    //     'FECHA_ENTREGA' => '0',
    //     'VALOR_ASEGURADO' => '',
    //     'OBSERVACION' => '',
    //     'USUARIO' => 'DEVELOP',
    //     'FECINS' => '2460223',
    //     'HORAINS' => '20:09',
    //     'FECMODIF' => '2460223',
    //     'HORAMODIF' => '20:09',
    //     'STATUS' => '100',
    //     'TIPOPED' => '',
    //     'CORTO_VENCIMIENTO' => '',
    //     'RESER1' => '',
    //     'RESER2' => '',
    //     'RESER3' => '',
    //     'RESER4' => '',
    //     'RESER5' => '',
    // );
        
    // $curl = curl_init($url);
    // curl_setopt($curl, CURLOPT_POST, true);
    // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
    // $result = curl_exec($curl);
    // curl_close($curl);
    // echo $result;

    // //Lineas de pedidos
    // $url1 = 'http://localhost/orion/back-end/api/registro_pedidos.php';
    // $postData1 = array(
    //     'ID_LIN_PEDIDO' => 140,
    //     'DIVISION' => '0091',
    //     'CODPED' => 'R87032104',
    //     'CODART' => '690013389',
    //     'CODLOT' => '13011F',
    //     'CADUCI' => '',
    //     'DIAS_CADUCIDAD' => 0,
    //     'ACON' => '',
    //     'DESCRIPCION_ACON' => '',
    //     'VALOR_UNITARIO' => 0,
    //     'DESART' => 'PC FOTOULTRA 100 spot prev ff 50ml ff',
    //     'USUARIO' => 'DEVELOP',
    //     'FECINS' => 2460223,
    //     'HORAINS' => '20:09',
    //     'FECMODIF' => 2460223,
    //     'HORAMODIF' => '20:09',
    //     'STATUS' => 100,
    //     'CANTIDAD' => 107,
    //     'RESER1' => '',
    //     'RESER2' => '',
    //     'RESER3' => '',
    //     'RESER4' => ''
    // );
        
    // $curl1 = curl_init($url1);
    // curl_setopt($curl1, CURLOPT_POST, true);
    // curl_setopt($curl1, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($curl1, CURLOPT_POSTFIELDS, http_build_query($postData1));
    // $result1 = curl_exec($curl1);
    // curl_close($curl1);
    // echo $result1;


// $curl = curl_init($url);
// curl_setopt($curl, CURLOPT_POST, true);
// curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
// $result = curl_exec($curl);
// curl_close($curl);
// echo "<br/>";
// echo $result;
