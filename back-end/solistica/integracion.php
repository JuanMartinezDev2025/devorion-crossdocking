<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
$bodega = $_SESSION['bodega'];

function contar_cajas($conexion, $remesa, $tipo_caja)
{
    $sql = "SELECT COUNT(bultos_pedido_lin.caja) as cajas_secas FROM bultos_pedido_lin
            INNER JOIN bultos_pedido_cab ON bultos_pedido_cab.cod_pedido = bultos_pedido_lin.cod_pedido
            WHERE bultos_pedido_lin.cod_pedido = '$remesa' AND bultos_pedido_lin.caja = '$tipo_caja'";
    $result = $conexion->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }
    return $resultarray[0]['cajas'];
}

if ($metodo == 'GET') {
}

if ($metodo == 'POST') {
}

if ($metodo == 'PUT') {

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    if (isset($decodedData['remesa'])) {

        $remesa = $decodedData['remesa'];

        $sql = "SELECT * FROM bultos_pedido_cab WHERE `remesa`='$remesa'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        $id_cons = $resultarray[0]['id_cons'];
        $cod_pedido = $resultarray[0]['cod_pedido'];
        $remesa = $resultarray[0]['remesa'];
        $cliente = $resultarray[0]['cliente'];
        $agencia = $resultarray[0]['agencia'];
        $direccion = $resultarray[0]['direccion'];
        $bodega = $resultarray[0]['bodega'];
        $fecha_lectura = $resultarray[0]['fecha_lectura'];
        $fecha_cierre = $resultarray[0]['fecha_cierre'];
        $fecha_integracion = $resultarray[0]['fecha_integracion'];
        $cajas_sistema = $resultarray[0]['cajas_sistema'];
        $cajas_fisica = $resultarray[0]['cajas_fisica'];
        $observacion_cierre = $resultarray[0]['observacion_cierre'];
        $confirmacion_pedido = $resultarray[0]['confirmacion_pedido'];
        $COLUMNA15 = $resultarray[0]['COLUMNA15'];
        $COLUMNA16 = $resultarray[0]['COLUMNA16'];
        $COLUMNA17 = $resultarray[0]['COLUMNA17'];

        $file_data_update = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
        $data_pedidos_update = file_get_contents($file_data_update);
        $pedidos_update = json_decode($data_pedidos_update, true);

        $file_data = "http://129.146.161.23/backEnd_Orion/pedido_orion.php?pedido=$cod_pedido";
        $data_pedidos = file_get_contents($file_data);
        $pedidos = json_decode($data_pedidos, true);

        $guia = $pedidos[0]['remesa'];
        $pedido = $pedidos[0]['codigo_pedido'];
        $cod_cliente = $pedidos[0]['codigo_cliente'];
        $nom_cliente = $pedidos[0]['nombre_cliente'];
        $direccion = $pedidos[0]['direccion_cliente'];
        $poblacion = $pedidos[0]['ciudad_cliente'];
        $dane = $pedidos[0]['codigo_dane'];
        $obs = $pedidos[0]['observaciones'];
        $tel = $pedidos[0]['telefono_cliente'];
        $orden_compra = $pedidos[0]['orden_compra'];
        $valor_declarado = $pedidos[0]['valor_declarado'];
        $bodega = $pedidos[0]['bodega'];
        $divicion = $pedidos[0]['codigo_division'];

        $fecha_pedido = $pedidos[0]['fecha_pedido'];
        $fecha_cita = $pedidos[0]['fecha_cita'];

        $cajas_neveras = $pedidos[0]['cajas_neveras'];
        $kilos_neveras = $pedidos[0]['kilos_neveras'];
        $cajas_secas = $pedidos[0]['cajas_secas'];
        $kilos_secas = $pedidos[0]['kilos_secas'];
        $observaciones = $pedidos[0]['observaciones'];
        $codigo_cliente_sol = $pedidos[0]['codigo_cliente_sol'];

        $serie_expe = $pedidos_update['serie_exp'];
        $cajas = $pedidos_update['cajas'];
        $fecha_registro = $pedidos_update['fecha_registro'];
        $fecha_apertura = $pedidos_update['fecha_apertura'];
        $fecha_terminacion = $pedidos_update['fecha_terminacion'];

        if (strpos($obs, "'") !== false) {
            $obs = '';
        }

        $url = "https://stardeliveries.solistica.com/stardeliveries/aingreso_despachos_v1.aspx?wsdl";
        $despacho = array(
            "Ingdespachos" =>
            array("IngDespachosV1Item" =>
            array(
                "REMESA" => $guia,
                "FECHA_REGISTRO" => $fecha_pedido,
                "NIT_CLIENTE" => "8300464113",
                "DIVISION" => $divicion,
                "CODIGO_ORIGEN" => "11001000",
                "CODIGO_DESTINATARIO" => $cod_cliente,
                "NOMBRE_DESTINATARIO" => $nom_cliente,
                "CODIGO_DESTINO" => $dane,
                "DIRECCION" => $direccion,
                "CAJAS" => $cajas_secas,
                "KILOS" => $kilos_secas,
                "CAJAS_NEVERAS" => $cajas_neveras,
                "KILOS_NEVERAS" => $kilos_neveras,
                "TIPO_SERVICIO" => "01",
                "DOCUMENTO_1" => $pedido,
                "DOCUMENTO_2" => "",
                "DOCUMENTO_3" => "",
                "DOCUMENTO_4" => "",
                "VALOR_DECLARADO" => $valor_declarado,
                "ORDEN_COMPRA" => $orden_compra,
                "OBSERVACIONES" => $observaciones,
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
            $respuesta = $jsonstring;
        } catch (SoapFault $e) {
            $respuesta = $e->getMessage();
        }

        if (strpos($obs, "'") !== false) {
            $obs = '';
        }

        $sql = "UPDATE `tmp_solistica` SET `respuesta` = '$respuesta' WHERE `guia` = '$remesa'";
        $result = $mysqli->query($sql);

        if(!$result){
            echo 200;
        }else{
            echo 400;
        }
        
    }
}

if ($metodo == 'DELETE') {
}
