<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

if ($metodo == 'GET') {

    if (isset($_GET['cosmetica'])) {
        $sql="SELECT * FROM recepciones";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i=0;
        foreach($result as $key){

            if($key['ESTADO']==1){
                $boton_estado= "<span class='badge badge-success' style='font-size: 10px;'>Correcto</span>";
            }else{
                $boton_estado= "<span class='badge badge-danger' style='font-size: 10px;'>Error</span>";
            }

            $resultarray[$i]['ID_CONS'] = $key['ID_CONS'];
            $resultarray[$i]['CODRECEP'] = $key['CODRECEP'];
            $resultarray[$i]['CODALBPROVE'] = $key['CODALBPROVE'];
            $resultarray[$i]['FECRECEP'] = $key['FECRECEP'];
            $resultarray[$i]['CODALBTRAN'] = $key['CODALBTRAN'];
            $resultarray[$i]['CODDIV'] = $key['CODDIV'];
            $resultarray[$i]['NRO_REF'] = $key['NRO_REF'];
            $resultarray[$i]['TOTAL_UND'] = $key['TOTAL_UND'];
            $resultarray[$i]['ESTADO'] = $key['ESTADO'];
            $resultarray[$i]['boton_estado'] = $boton_estado;
            $resultarray[$i]['RESPONSE'] = $key['RESPONSE'];
            $resultarray[$i]['FECHA_PROCESO'] = $key['FECHA_PROCESO'];
            $resultarray[$i]['RESER1'] = $key['RESER1'];
            $resultarray[$i]['RESER2'] = $key['RESER2'];
            $resultarray[$i]['RESER3'] = $key['RESER3'];
            $i++;
        }

        echo json_encode($resultarray);
    }

}

if ($metodo == 'POST') {

}

if ($metodo == 'PUT') {

}

if ($metodo == 'DELETE') {

}