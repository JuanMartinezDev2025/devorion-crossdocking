<?php
Header('Access-Control-Allow-Origin', '*');
Header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
Header('Access-Control-Allow-Headers', 'Content-Type');

include('../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

// var_dump($_POST);

if (isset($_POST['remesa'])) {  //Sino, se hace el registro

    $remesa = $_POST['remesa'];
    $sql = "SELECT * FROM pedidos_verificador WHERE NRO_DOCUMENTO_PEDIDO = '$remesa'";

    $result = $mysqli->query($sql);
    $resultarray = array();

    // http://129.146.151.238/orion/solistica.php?guias=211630157859

    foreach($result as $key){
        $resultarray[] = $key;
    }

    $url1 = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
    $datos_orion1 = file_get_contents($url1);
    $jsonstring1 = json_decode($datos_orion1, true);
    $id = $resultarray[0]['id'];
    $codped = $resultarray[0]['NRO_PEDIDO_CTE'];
    $remesa = $_POST['remesa'];
    $codcli = $resultarray[0]['CODIGO_CLIENTE'];
    $descli = $_POST['cliente'];
    $tel = $resultarray[0]['TELEFONO_DEST'];
    $direccion = $jsonstring1['direccion'];
    $poblacion = $jsonstring1['poblacion'];
    $cajas = $jsonstring1['cajas'];
    $obs = $_POST['obs'];
    $cajas_seca = $_POST['caja_seca'];
    $cajas_fria = $_POST['caja_fria'];
    $estado = $resultarray[0]['STATUS'];

    $valor_d = $jsonstring1['valor_declarado'];
    $div = $jsonstring1['divicion'];
    $serie_exp = $jsonstring1['serie_expe'];
    $bodega = $jsonstring1['bodega'];

    $fec_pedido = $resultarray[0]['FECHA_PEDIDO'];
    $fec_servicio = $resultarray[0]['FECHA_ENTREGA'];
    $fecha_entrega = $resultarray[0]['FECHA_ENTREGA'];

    $divage = "";
    $codage = "";
    $oc = "";
    $dane = "";
    
    $peso_seco = "";
    $peso_frio = "";
    if ($peso_frio < 1) {
        $peso_frio = 1;
    }

    $fec_carga = date("Y-m-d H:i:s");
    $fech_registro = date("d/m/Y");

    $sql="INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, `estado`,
                                      `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`, `valor_declarado`, `num_cajas`,
                                      `serie_expedicion`, `fecha_registro`, `fecha_apertura`, `fecha_terminacion`, `fecha_salida`, 
                                      `fecha_asigna`, `fecha_entrega`, `obv_entrega`) VALUES 
                                      (null,'$id','$remesa','$codcli','$descli','$codped','$direccion','$estado',
                                      '','','$poblacion','$bodega','$div','$fec_pedido','$valor_d','$cajas',
                                      '$serie_exp','$fech_registro','','','',
                                      '','$fecha_entrega','$obs')";
    $result=$mysqli->query($sql);

    $url = "https://stardeliveries.solistica.com/stardeliveries/aingreso_despachos_v1.aspx?wsdl";
    $despacho = array(
        "Ingdespachos" =>
        array("IngDespachosV1Item" =>
        array(
            "REMESA" => $remesa,
            "FECHA_REGISTRO" => $fech_registro,
            "NIT_CLIENTE" => "8300464113",
            "DIVISION" => $divage,
            "CODIGO_ORIGEN" => "11001000",
            "CODIGO_DESTINATARIO" => $codcli,
            "NOMBRE_DESTINATARIO" => $descli,
            "CODIGO_DESTINO" => $dane,
            "DIRECCION" => $direccion,
            "CAJAS" => $cajas_seca,
            "KILOS" => $peso_seco,
            "CAJAS_NEVERAS" => $cajas_fria,
            "KILOS_NEVERAS" => $peso_frio,
            "TIPO_SERVICIO" => "01",
            "DOCUMENTO_1" => $codped,
            "DOCUMENTO_2" => "",
            "DOCUMENTO_3" => "",
            "DOCUMENTO_4" => "",
            "VALOR_DECLARADO" => $valor_d,
            "ORDEN_COMPRA" => $oc,
            "OBSERVACIONES" => $obs,
            "PROCESO" => "",
            "MENSAJE" => ""
        )),
        "Usuario" => "WEBDESPHAREX",
        "Clave" => "PHAREXDES/12*30$"
    );

    try {
        $client = new SoapClient($url);
        $result = $client->DESPACHOS($despacho);
        $result_array = (array) $result;
        $result_array = (array) $result_array['Resultingdespachos'];
        $result_array = (array) $result_array['IngDespachosV1Item'];
        $jsonstring = json_encode($result_array);
        echo $jsonstring;
    } catch (SoapFault $e) {
        echo $e->getMessage();
    }
}
