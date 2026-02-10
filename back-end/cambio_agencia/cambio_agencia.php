<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
session_start();
$fecha_proceso = date("Y-m-d H:i:s");
$user = $_SESSION['username'];

if ($metodo == 'GET') {
    if (isset($_GET['pedido'])) {

        $pedido = $_GET['pedido'];
        $agencia = $_GET['agencia'];

        $url = "http://129.146.161.23/backEnd_Orion/actualiza_agencia.php?pedido=$pedido&agencia=$agencia";
        $datos = file_get_contents($url);
        $datos_array = json_decode($datos, true);

        $msg = $datos_array[0]['msg'];

        if ($datos_array[0]['status'] == 's') {
            $alerta_color = 'success';
            $msg_f = "<strong>$msg</strong>";
        } else {
            $alerta_color = 'danger';
            $msg_f = "<strong>$msg</strong>";
        }

        $i = 0;
        $array = array(
            'alerta' => $alerta_color,
            'msg' => $msg_f
        );

        echo json_encode($array);
    }
    if (isset($_GET['recepcion'])) {

        $recepcion = $_GET['recepcion'];
        $linea = $_GET['linea'];
        $lote = $_GET['lote'];
        $cantidad = $_GET['cantidad'];
        $tipo_proceso = $_GET['tipo_proceso'];

        $url = "http://129.146.161.23/backEnd_Orion/actualiza_agencia.php?recepcion=$recepcion&linea=$linea&lote=$lote&cantidad=$cantidad&proceso=$tipo_proceso";
        $datos = file_get_contents($url);
        $datos_array = json_decode($datos, true);

        $msg = $datos_array[0]['msg'];

        if ($datos_array[0]['status'] == 's') {
            $alerta_color = 'success';
            $msg_f = "<strong>$msg</strong>";
        } else {
            $alerta_color = 'danger';
            $msg_f = "<strong>$msg</strong>";
        }

        $i = 0;
        $array = array(
            'alerta' => $alerta_color,
            'msg' => $msg_f
        );

        echo json_encode($array);
    }
}

if ($metodo == 'POST') {
    if (isset($_POST['bulto'])) {
    }
}
