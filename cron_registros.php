<?php

date_default_timezone_set('America/Bogota');
include('./config/database.php');

$url = "http://129.146.161.23/BackEnd_Orion/recepciones.php?lista";
$datos = file_get_contents($url);
$datos_json = json_decode($datos, true);

function consul_resep($mysqli, $codrecep)
{
    $sql = "SELECT * FROM recepciones WHERE CODRECEP = '$codrecep'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    if(empty($resultarray)){
        return false;
    }else{
        return true;
    }
}

foreach ($datos_json as $key) {
    $codrecep = $key['codrecep'];
    $codalbprove = $key['codalbprove'];
    $fecrecep = $key['fecrecep'];
    $codalbtran = $key['codalbtran'];
    $coddiv = $key['coddiv'];
    $nro_ref = $key['nro_ref'];
    $total_und = $key['total_und'];
    $fecha_proceso = date('Y-m-d H:i:s');
    
    $consul_resep = consul_resep($mysqli, $codrecep);

    if ($consul_resep == false) {
        $url = "http://129.146.161.23/cosmetika/entradaMercancia.php?recepcion=".$codrecep;
        $datos = file_get_contents($url);
        $datos_int = json_decode($datos, true);
        foreach ($datos_int as $int) {
            $estado_int = $int['estado'];
            $msg_int = str_replace("'","",$int['msg']);
        }
        $sql = "INSERT INTO `recepciones`(`ID_CONS`, `CODRECEP`, `CODALBPROVE`, `FECRECEP`, `CODALBTRAN`, `CODDIV`, `NRO_REF`, `TOTAL_UND`, `ESTADO`, `RESPONSE`, `FECHA_PROCESO`, `RESER1`, `RESER2`, `RESER3`) VALUES 
                                         (null,'$codrecep','$codalbprove','$fecrecep','$codalbtran','$coddiv','$nro_ref','$total_und','$estado_int','$msg_int','$fecha_proceso','','','')";
        $result = $mysqli->query($sql);
        
        $url_update = "http://129.146.161.23/BackEnd_Orion/recepciones.php?codrecep=".$codrecep;
        $update = file_get_contents($url_update);
        
        // $json[] = array(
        //     'code' => 200,
        //     'message' => 'Recepcion '.$codrecep.' creada con exito'
        // );
        // $jsonstring = json_encode($json);
        // echo $jsonstring;

    }
    // else{
    //     $json[] = array(
    //         'code' => 409,
    //         'message' => 'Se esta intentando crear un codigo que ya existe, por favor validar.'
    //     );
    //     $jsonstring = json_encode($json);
    //     echo $jsonstring;
    // }
}
?>