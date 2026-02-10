<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

function consul_bulto($cod_bulto)
{
    $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$cod_bulto";
    $data_pedidos = file_get_contents($url);
    return json_decode($data_pedidos, true);
}

function contar_errores($mysqli, $cod_bulto){
    $sql="SELECT COUNT(*) AS cont_error FROM reporte_bultos_verifica WHERE bulto = '$cod_bulto'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }
    return $resultarray[0]['cont_error'];
}

if ($metodo == 'GET') {

    if (isset($_GET['fecha_inicial'])) {
        $fecha_inicial = $_GET['fecha_inicial'] . " 00:00:00";
        $fecha_fin = $_GET['fecha_fin'] . " 23:59:59";

        $sql = "SELECT codbulto, COUNT(*) nro_ref, SUM(cantverificada) cant_verf, usuario, fec_termina 
            FROM bultos_verifica WHERE fecha BETWEEN '$fecha_inicial' AND '$fecha_fin' GROUP by codbulto";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i = 0;
        foreach ($result as $key) {
            $resultarray[$i]['codbulto'] = $key['codbulto'];
            $resultarray[$i]['nro_ref'] = $key['nro_ref'];
            $resultarray[$i]['cant_verf'] = $key['cant_verf'];
            $resultarray[$i]['usuario'] = $key['usuario'];
            $resultarray[$i]['fec_termina'] = $key['fec_termina'];
            $i++;
        }

        echo json_encode($resultarray);
    }

    if (isset($_GET['bulto'])) {
        $bulto = $_GET['bulto'];

        $sql = "SELECT * FROM bultos_verifica WHERE codbulto = '$bulto'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);
    }

    if (isset($_GET['informe'])) {
        $fecha_inicial = $_GET['fecha_inicial1'] . " 00:00:00";
        $fecha_fin = $_GET['fecha_fin'] . " 23:59:59";

        $sql = "SELECT codbulto, COUNT(*) nro_ref, SUM(cantverificada) cant_verf, usuario, fec_termina, fecha
            FROM bultos_verifica WHERE fecha BETWEEN '$fecha_inicial' AND '$fecha_fin' GROUP by codbulto";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i = 0;
        foreach ($result as $key) {
            $data_bulto = consul_bulto($key['codbulto']);
            $remesa = $data_bulto[0]['remesa'];

            switch ($data_bulto[0]['agencia']) {
                case 'PHAREX':

                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    break;

                case 'OPENLOG':

                    $url1 = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    break;

                case 'OPENGALD':

                    $url1 = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    break;

                case 'OPENCELTA':

                    $url1 = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    break;

                case 'landfast':

                    break;

                case 'coordinadora':

                    break;
            }

            $resultarray[$i]['codbulto'] = $key['codbulto'];
            $resultarray[$i]['nro_ref'] = $key['nro_ref'];
            $resultarray[$i]['cant_verf'] = $key['cant_verf'];
            $resultarray[$i]['usuario'] = $key['usuario'];
            $resultarray[$i]['fec_termina'] = $key['fec_termina'];
            $resultarray[$i]['fecha'] = $key['fecha'];
            $resultarray[$i]['errores'] = contar_errores($mysqli, $key['codbulto']);
            $resultarray[$i]['cliente'] = $data_bulto[0]['cliente'];
            $resultarray[$i]['division'] = $pedidos[0]['division'];
            $resultarray[$i]['cantidad_pedida'] = $data_bulto[0]['total_bultos'];
            
            $i++;
        }

        echo json_encode($resultarray);
    }

    if (isset($_GET['errores'])) {
        $fecha_inicial = $_GET['fecha_inicial1'] . " 00:00:00";
        $fecha_fin = $_GET['fecha_fin'] . " 23:59:59";

        $sql = "SELECT * FROM `reporte_bultos_verifica` WHERE fecha BETWEEN '$fecha_inicial' AND '$fecha_fin'";
        $result = $mysqli->query($sql);
        $resultarray = array();

        foreach ($result as $key) {
            $resultarray[] = $key;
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