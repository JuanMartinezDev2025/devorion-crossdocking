<?php

$info = 'http://129.146.151.238/bultos/valor_asegurado.php?p=0';
$data = file_get_contents($info);
$pedidos = json_decode($data, true);

foreach ($pedidos as $pedido) {

    $cod_ped = $pedido['pedido'];
    $pob = $pedido['poblacion'];
    $nro_cajas = $pedido['nro_cajas'];
    $fec_carga = date('Y-m-d H:i:s');
    $divi = $pedido['coddiv'];
    $nit = $pedido['nit'];

    // $info = "https://orion.logitrack.com.co/back-end/consul_valor_presup.php?cod_ped=$cod_ped&nit=$nit";
    $info = "http://localhost/orion/back-end/consul_valor_presup.php?cod_ped=R6000025654&nit=830012269-7";
    // $info = "https://orion.logitrack.com.co/back-end/consul_valor_presup.php?cod_ped=R6000025654&nit=830012269-7";
    $data = file_get_contents($info);

    if ($divi == '0005') {
        $vat = 20000;
        $va = 20000;
    }
    if ($divi == '0075') {
        if ($pob == '11001000-BOGOTA D.C.') {
            $va = 506000;
        } else {
            $va = 719000;
        }
        $vat = $va * $nro_cajas;
    }
    if ($divi == '0016') {
        $vat = $data * 0.6;
    }
    if ($divi == '0009') {
        $vat = 250000;
        $va = 250000;
    }
    if ($divi == '0010') {
        $vat = 300000;
        $va = 300000;
    }
    if ($divi == '0015') {
        $vat = 300000;
        $va = 300000;
    }
    if ($divi == '0019') {
        $vat = $data;
    }
    if ($divi == '0021') {
        $vat = 300000;
        $va = 300000;
    }
    if ($divi == '0026') {
        $vat = $data;
    }
    if ($divi == '0032') {
        $vat = $data;
    }
    if ($divi == '0033') {
        $vat = $data * 0.6;
    }
    if ($divi == '0035') {
        $vat = $data * 0.5;
    }
    // if ($divi == '0037') {
        
    // }
    if ($divi == '0040') {
        $vat = 300000;
        $va = 300000;
    }
    if ($divi == '0041') {
        $vat = $data * 0.5;
    }
    if ($divi == '0043') {
        $vat = $data;
    }
    if ($divi == '0048') {
        $vat = $data * 0.5;
    }
    if ($divi == '0049') {
        $vat = $data;
    }
    if ($divi == '0054') {
        $vat = $data * 0.4;
    }
    if ($divi == '0055') {
        $vat = $data;
    }
    if ($divi == '0058') {
        $vat = $data;
    }
    if ($divi == '0062') {
        $vat = $data;
    }
    if ($divi == '0063') {
        $vat = $data;
    }
    if ($divi == '0068') {
        $vat = $data;
    }
    if ($divi == '0070') {
        $vat = $data;
    }
    if ($divi == '0079') {
        $vat = $data;
    }
    if ($divi == '0082') {
        $vat = $data;
    }
    if ($divi == '0083') {
        $vat = $data;
    }


    $info_p = 'http://129.146.151.238/bultos/valor_asegurado.php?p=1&ped=' . $cod_ped . '&v=' . $vat;
    $data_p = file_get_contents($info_p);
    echo $data_p;
}
