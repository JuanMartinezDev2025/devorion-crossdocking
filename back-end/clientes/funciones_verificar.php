<!-- 
Validar cliente - Sacar división
http://129.146.151.238/bultos/verifica_pedidos.php?division=830046411-3

Validar artículo
http://129.146.151.238/bultos/verifica_pedidos.php?articulo=DEMO-0000

Validar pedido
http://129.146.151.238/bultos/verifica_pedidos.php?pedido=DEMO01ClAMP&divi=0000
-->

<?php

function valCliente($nit){
    $url = "http://129.146.151.238/bultos/verifica_pedidos.php?division=$nit";
    $datos = file_get_contents($url);
    $datos = json_decode($datos, true);
    $datos = $datos[0]['division'];
    return $datos;
}

function valArticulo($articulo){
    $url = "http://129.146.151.238/bultos/verifica_pedidos.php?articulo=$articulo";
    $datos = file_get_contents($url);
    $datos = json_decode($datos, true);
    $datos = $datos[0]['articulo'];
    return $datos;
}

function valPedido($pedido, $divi){
    $url = "http://129.146.151.238/bultos/verifica_pedidos.php?pedido=$pedido&divi=$divi";
    $datos = file_get_contents($url);
    $datos = json_decode($datos, true);
    $datos = $datos[0]['pedido'];
    return $datos;
}

function consul_articulo_ip6($conexion, $codart){

    $codart = explode('-', $codart);

    // $sql = "SELECT * FROM articulos_ip6 WHERE CODART = '$codart'";
    $sql = "SELECT * FROM articulos_ip6 WHERE CODARTDIV = '$codart[0]'";
    $result = $conexion->query($sql);
    $resultarray = array();

    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    if (empty($resultarray)) {
        $l = null;
        return $l;
    } else {
        return $resultarray[0]['CODART'];
    }
}

function consul_divsion($conexion, $nit){
    $sql = "SELECT CODDIV FROM divisiones_ip6 WHERE NIF LIKE '%$nit%'";

    $result = $conexion->query($sql);
    $resultarray = array();

    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    if (empty($resultarray)) {
        $l = null;
        return $l;
    } else {
        return $resultarray[0]['CODDIV'];
    }
}
?>