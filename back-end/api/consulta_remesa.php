<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
include('funciones.php');
$metodo = $_SERVER['REQUEST_METHOD'];
session_start();
$fecha_proceso = date("Y-m-d H:i:s");

if ($metodo == 'GET') {
    if (isset($_GET['fecha_despacho'])) {
        $remesa = $_GET['remesa'];
        $agencia = $_GET['agencia'];

        $sql = "SELECT DATE(fecha_integracion) as fecha_integracion FROM `bultos_pedido_cab` WHERE `remesa` LIKE '$remesa' AND `agencia` = '$agencia';";
        $result = $mysqli->query($sql);
        $resultarray = array();

        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo $resultarray[0]['fecha_integracion'];
    }

    if(isset($_GET['guia_logitrack'])){

        $remesa = $_GET['guia_logitrack'];

        $sql = "SELECT * FROM bultos_pedido_cab WHERE remesa = '$remesa'";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $url = "http://129.146.151.238/bultos/leer_guia.php?guia=$remesa";
        $datos = file_get_contents($url);
        $datos = json_decode($datos, true);

        $calcular_cajas_remesa = calcular_cajas_remesa($mysqli, $remesa);

        $cajas_secas = $calcular_cajas_remesa[0]['s'];
        $cajas_frias = $calcular_cajas_remesa[0]['f']+$calcular_cajas_remesa[0]['e'];

        $i = 0;
        foreach ($result as $key) {
            
            $datos_division = datos_division($mysqli, $key['division']);

            $resultarray[$i]['guia'] = $key['remesa'];
            $resultarray[$i]['pedido'] = $key['cod_pedido'];
            $resultarray[$i]['cod_cliente'] = $datos['cod_cliente'];
            $resultarray[$i]['nom_cliente'] = $key['cliente'];
            $resultarray[$i]['direccion'] = $key['direccion'];
            $resultarray[$i]['poblacion'] = $key['poblacion'];
            $resultarray[$i]['obs'] = $key['observaciones'];
            $resultarray[$i]['tel'] = $datos['tel'];
            $resultarray[$i]['caja_seca'] = $cajas_secas;
            $resultarray[$i]['caja_fria'] = $cajas_frias;
            $resultarray[$i]['division'] = $key['division'];
            $resultarray[$i]['des_divi'] = $datos_division[0]['DESDIV'];
            $resultarray[$i]['importe'] = $key['importe'];
            $resultarray[$i]['fecha_pedido'] = $key['fecha_pedido'];
            $resultarray[$i]['bodega'] = $key['bodega'];
            $i++;
        }

        echo json_encode($resultarray[0]);
    }
}
