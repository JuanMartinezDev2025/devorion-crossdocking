<?php
date_default_timezone_set('America/Bogota');
include('../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {
    if (isset($_GET['guia'])) {
        $nr = $_GET['guia'];
        $info = 'http://129.146.151.238/orion/leer_guia.php?guia=' . $nr;
        $data = file_get_contents($info);
        $pedidos = json_decode($data, true);
        //var_dump($pedidos);
        if ($pedidos == '') {
            echo "NO";
        } else {
            $json[] = array(
                'guia' => $pedidos['guia'],
                'cliente' => $pedidos['nom_cliente'],
                'cod_cliente' => $pedidos['cod_cliente'],
                'tel_cliente' => $pedidos['tel'],
                'pedido' => $pedidos['pedido'],
                'direccion' => $pedidos['direccion'],
                'poblacion' => substr($pedidos['poblacion'], 9),
                'detalles' => $pedidos['obs'],
                'caja_seca' => $pedidos['caja_seca'],
                'caja_fria' => $pedidos['caja_fria']
            );

            $jsonstring = json_encode($json[0]);
            echo $jsonstring;
        }
    }
}
