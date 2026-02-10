<?php

$server   = "localhost";
$username = "logitrac_usuario";
$password = "Logismart2023*";
$database = "logitrac_orion";

$mysqli = new mysqli($server, $username, $password, $database);

if ($mysqli->connect_error) {
    die('error'.$mysqli->connect_error);
}

function consul_ped_logitrack($conexion, $id_pedido){
    $sql = "SELECT * FROM tmp_logitrack WHERE codigo_pedido = '$id_pedido'";
    $result = $conexion->query($sql);
    $resultarray = array();

    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function comparar_ped_veri_logit($conexion, $id_pedido){
    $sql = "SELECT * FROM pedidos_verificador, tmp_logitrack WHERE pedidos_verificador.NRO_PEDIDO_CTE = tmp_logitrack.codigo_pedido AND codigo_pedido = '$id_pedido'";
    $result = $conexion->query($sql);
    $resultarray = array();

    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

    $url = "https://logitrack.systemsolutions.com.co/back-end/guias_ip6.php?guias=1";
    $datos_orion = file_get_contents($url);
    $jsonstring = json_decode($datos_orion, true);


    foreach ($jsonstring as $key) {

        $id_remesa = $key['guia'];
        $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$id_remesa";
        $datos_orion1 = file_get_contents($url1);
        $jsonstring1 = json_decode($datos_orion1, true);

        $id_pedido = $key['pedido'];
        $guia = $key['guia'];
        $cliente = $key['cliente'];
        $cod_cliente = $key['cod_cliente'];
        $direccion = $key['direccion'];
        $detalles = $key['detalles'];
        // $fecha_registro = $key['fecha_registro'];
        $fecha_asigna = $key['fecha_asigna'];
        $estado = $key['estado'];
        $subestado = $key['subestado'];
        $fecha_entrega = $key['fecha_entrega'];
        $foto1 = $key['foto1'];
        $id = $key['id'];

        $poblacion = $jsonstring1['poblacion'];
        // $obs = $jsonstring1['obs'];
        // $tel = $jsonstring1['tel'];
        $valor_declarado = $jsonstring1['valor_declarado'];
        $bodega = $jsonstring1['bodega'];
		$divicion = $jsonstring1['divicion'];
		$cajas = $jsonstring1['cajas'];
        $serie_expedicion = $jsonstring1['serie_expe'];
		$fecha_registro = $jsonstring1['fecha_registro'];
		$fecha_apertura = $jsonstring1['fecha_apertura'];
		$fecha_terminacion = $jsonstring1['fecha_terminacion'];

        $consul_ped_logitrack = consul_ped_logitrack($mysqli, $id_pedido);
        $comparar_ped_veri_logit = comparar_ped_veri_logit($mysqli, $id_pedido);

        if (empty($consul_ped_logitrack) && empty($comparar_ped_veri_logit)) {
            echo $insert_table = "INSERT INTO `tmp_logitrack`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, `estado`,
                                                         `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`, `valor_declarado`,
                                                         `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`, `fecha_terminacion`, 
                                                         `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`) 
                                                 VALUES (NULL,'$id','$guia','$cod_cliente','$cliente','$id_pedido','$direccion','$estado',
                                                        '$subestado','$foto1','$poblacion','$bodega','$divicion','$fecha_registro','$valor_declarado',
                                                        '$cajas','$serie_expedicion','$fecha_registro','$fecha_apertura','$fecha_terminacion',
                                                        '$fecha_registro','$fecha_asigna','$fecha_entrega','$detalles')";
            $result = $mysqli->query($insert_table);
        }
    
}
