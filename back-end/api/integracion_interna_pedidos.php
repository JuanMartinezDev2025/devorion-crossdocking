<?php

include("../../config/database.php");

$sql = "SELECT NRO_PEDIDO_CTE FROM pedidos_verificador WHERE STATUS = '100'";
$result = $mysqli->query($sql);
$listaPedidos = array();

$i = 0;
foreach ($result as $key) {
    $listaPedidos[$i] = $key['NRO_PEDIDO_CTE'];
    $i++;
}

function actualizar_pedido($mysqli, $pedido){
    $sql="UPDATE `pedidos_verificador` SET `STATUS` = '200' WHERE `NRO_PEDIDO_CTE` = '$pedido'";
    $mysqli->query($sql);
}

$pedidosUnicos = array_unique($listaPedidos);

foreach ($listaPedidos as $key1) {

    $sql1 = "SELECT * FROM pedidos_verificador WHERE NRO_PEDIDO_CTE = '$key1' LIMIT 1";
    $result1 = $mysqli->query($sql1);
    $resultarray1 = array();
    foreach ($result1 as $key2) {
        $codped = $key2['NRO_PEDIDO_CTE'];
        $supedido = $key2['NRO_PEDIDO_CTE'];
        $codcli = $key2['CODIGO_CLIENTE'];
        $nit = $key2['NIT'];
        $descli = $key2['NOMBRE'];
        $poblacion = $key2['CIUDAD_DEST'];
        $direccion = $key2['DIRECCION_DESTINATARIO'];
        $telefono = $key2['TELEFONO_DEST'];
        $fecha_pedido = $key2['FECHA_PEDIDO'];
        $fecha_entrega = $key2['FECHA_ENTREGA'];
        $valor_asegurado = $key2['VALOR_ASEGURADO'];
        $observacion = $key2['OBSERVACION'];
        $cliente = "0091";
        $usuario = "DEVELOP";
        $clave = "8s0mh68xbt";
        $lista_articulos = array();

        $pedido = $key2['NRO_PEDIDO_CTE'];
        actualizar_pedido($mysqli, $pedido);

        $sql2 = "SELECT * FROM pedidos_verificador WHERE NRO_PEDIDO_CTE = '$pedido'";
        $result2 = $mysqli->query($sql2);
        $resultarray1 = array();

        foreach ($result2 as $key3) {

            $lineas_pedidos = array(
                'codart' => $key3['CODIGO_ARTICULO'],
                'codlot' => $key3['NRO_LOTE'],
                'desart' => $key3['DESCRIPCION_ARTICULO'],
                'caduci' => '',
                'cantidad' => $key3['CANTIDAD'],
                'dias_caduci' => $key3['DIAS_CADUCIDAD'],
                'acon' => $key3['ACONDICIONAR'],
                'descripcion_acon' => $key3['DESCRIP_ACONDICIONAMIENTO'],
                'valor_unitario' => $key3['VR_UNITARIO'],
            );
            $lista_articulos[] = $lineas_pedidos;
        }
        $url = 'http://localhost/orion/back-end/api/registro_pedidos.php';
        $postData = array(
            "codped" => $codped,
            "supedido" => $supedido,
            "codcli" => $codcli,
            "nit" => $nit,
            "descli" => $descli,
            "poblacion" => $poblacion,
            "direccion" => $direccion,
            "telefono" => $telefono,
            "fecha_pedido" => $fecha_pedido,
            "fecha_entrega" => $fecha_entrega,
            "valor_asegurado" => $valor_asegurado,
            "observacion" => $observacion,
            "lineas_pedidos" => $lista_articulos,
            "cliente" => "0091",
            "usuario" => "DEVELOP",
            "clave" => "8s0mh68xbt"
        );

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
        $result = curl_exec($curl);
        curl_close($curl);
        echo "<br/>";
        echo $result;
    }
}