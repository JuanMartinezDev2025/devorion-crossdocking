<?php

date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
session_start();
$fecha_proceso = date("Y-m-d H:i:s");
$user = $_SESSION['username'];

if ($metodo == 'GET') {
    if (isset($_GET['bulto'])) {

        $bulto = $_GET['bulto'];

        $sql = "SELECT MAX(num_copia) as num_max, cod_bulto_copia, cod_bulto_original FROM bultos_adicionales 
            WHERE cod_bulto_original = '$bulto'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        if ($resultarray[0]['num_max']==null) {
            // echo "bandera1";
            $bulto_cons = $bulto.'1';
            $num_bulto = 1;
        } else {
            // echo "bandera2";
            $num_max = $resultarray[0]['num_max'];
            $num_bulto = $num_max+1;
            $bulto_cons = $resultarray[0]['cod_bulto_original'].$num_bulto;
        }

        $sql1 = "INSERT INTO `bultos_adicionales`(`id_cons`, `cod_bulto_copia`, `cod_bulto_original`, `num_copia`) VALUES 
                                              (null,'$bulto_cons','$bulto','$num_bulto')";

        $result1 = $mysqli->query($sql1);

        if (!$result1) {
            $estado = 400;
        } else {
            $estado = 200;
        }

        $json[] = array(
            'num_bulto' => $num_bulto,
            'bulto_cons' => $bulto_cons,
            'bulto' => $bulto,
            'estado' => $estado
        );

        echo json_encode($json);
    }
}

if ($metodo == 'POST') {
}
