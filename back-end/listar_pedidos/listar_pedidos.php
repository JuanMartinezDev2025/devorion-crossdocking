<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
$fecha_actual = date('Y-m-d H:i:s');

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
$bodega = $_SESSION['bodega'];

function contar_cajas($conexion, $remesa, $tipo_caja){
    $sql="SELECT COUNT(bultos_pedido_lin.caja) as cajas_secas FROM bultos_pedido_lin
            INNER JOIN bultos_pedido_cab ON bultos_pedido_cab.cod_pedido = bultos_pedido_lin.cod_pedido
            WHERE bultos_pedido_lin.cod_pedido = '$remesa' AND bultos_pedido_lin.caja = '$tipo_caja'";
    $result = $conexion->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }
    return $resultarray[0]['cajas'];
}

function token_landfast(){
    $curl = curl_init();
 
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'http://recursos.landfast.net/WsClientes/api/Pharex/ValidarUsuario',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{
      "Usuario": "pharex",
      "Clave": "Ph4r3x$$2022"
    }',
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
      ),
    ));
     
    $response = curl_exec($curl);
     
    curl_close($curl);
    return $response;
}

function lista_bultos($mysqli, $pedido, $division, $serie_expe)
{
    $sql = "SELECT * FROM bultos_pedido_lin WHERE cod_pedido = '$pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();

    $query_fact = mysqli_query($mysqli, "SELECT * FROM divisiones_ip6 WHERE CODDIV = '$division'");
    $dat = mysqli_fetch_array($query_fact);
    $division_data = $dat['DESDIV'];

    $i = 0;
    foreach ($result as $key) {
        $resultarray[$i]["NombreEmpresa"] = $division_data;
        $resultarray[$i]["CodigoBulto"] = $key['cod_bulto'];
        $resultarray[$i]["NrBulto"] = $key['num_bulto'];
        $resultarray[$i]["Peso"] = 2;
        $resultarray[$i]["Serie"] = $serie_expe;
        $resultarray[$i]["Ubicacion"] = "";
        $resultarray[$i]["Zona"] = "";
        $i++;
    }
    return $resultarray;
}

if ($metodo == 'GET') {

    if (isset($_GET['estado'])) {
        $agencia = $_GET['agencia'];
        $estado = $_GET['estado'];
        $fecha_ini = $_GET['fecha_ini'] . ' 00:00:00';
        $fecha_fin = $_GET['fecha_fin'] . ' 23:59:59';

        switch ($estado) {
            case 'lectura':

                $sql = "SELECT * FROM bultos_pedido_cab WHERE 
                agencia = '$agencia' AND 
                confirmacion_pedido = '$estado' AND 
                fecha_lectura BETWEEN '$fecha_ini' AND '$fecha_fin' AND
                bodega = '$bodega'";

                break;

            case 'cerrado':

                $sql = "SELECT * FROM bultos_pedido_cab WHERE 
                agencia = '$agencia' AND 
                confirmacion_pedido = '$estado' AND 
                fecha_cierre BETWEEN '$fecha_ini' AND '$fecha_fin' AND
                bodega = '$bodega'";

                break;

            case 'integrado':

                $sql = "SELECT * FROM bultos_pedido_cab WHERE 
                agencia = '$agencia' AND 
                confirmacion_pedido = '$estado' AND 
                fecha_integracion BETWEEN '$fecha_ini' AND '$fecha_fin' AND
                bodega = '$bodega'";

                break;
        }

        $result = $mysqli->query($sql);
        $resultarray = array();
        $i = 0;

        foreach ($result as $key) {

            $cod_pedido = $key['cod_pedido'];
            $agencia = $key['agencia'];

            $boton_bultos = "";

            switch ($key['confirmacion_pedido']) {
                case 'lectura':
                    $estado = 'Pendiente';
                    break;

                case 'cerrado':
                    $estado = 'Cerrado';
                    break;

                case 'integrado':
                    $estado = 'Integrado';
                    break;
            }

            $resultarray[$i]['id_cons'] = $key['id_cons'];
            $resultarray[$i]['cod_pedido'] = $key['cod_pedido'];
            $resultarray[$i]['remesa'] = $key['remesa'];
            $resultarray[$i]['cliente'] = $key['cliente'];
            $resultarray[$i]['agencia'] = $key['agencia'];
            $resultarray[$i]['direccion'] = $key['direccion'];
            $resultarray[$i]['cajas_sistema'] = $key['cajas_sistema'];
            $resultarray[$i]['cajas_fisica'] = $key['cajas_fisica'];
            $resultarray[$i]['observacion_cierre'] = $key['observacion_cierre'];
            $resultarray[$i]['confirmacion_pedido'] = $estado;
            $resultarray[$i]['ver_bultos'] = $boton_bultos;
            $i++;
        }
        echo json_encode($resultarray);
    }

    if (isset($_GET['cod_pedido'])) {
        $agencia = $_GET['agencia'];
        $cod_pedido = $_GET['cod_pedido'];

        $sql = "SELECT * FROM bultos_pedido_lin WHERE agencia = '$agencia' AND cod_pedido = '$cod_pedido'";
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

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    if (isset($decodedData['integracion'])) {

        $integracion = $decodedData['integracion'];
        foreach ($integracion as $key) {
            
            $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='integrado', `fecha_integracion`='$fecha_actual' WHERE `id_cons`='$key'";
            $result = $mysqli->query($sql);

            $sql = "SELECT * FROM bultos_pedido_cab WHERE `id_cons`='$key'";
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
            

            switch ($resultarray[0]['agencia']) {
                case 'PHAREX':

                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    $guia = $pedidos['guia'];
                    $pedido = $pedidos['pedido'];
                    $cod_cliente = $pedidos['cod_cliente'];
                    $nom_cliente = $pedidos['nom_cliente'];
                    $direccion = $pedidos['direccion'];
                    $poblacion = $pedidos['poblacion'];
                    $obs = $pedidos['obs'];
                    $tel = $pedidos['tel'];
                    $valor_declarado = $pedidos['valor_declarado'];
                    $bodega = $pedidos['bodega'];
                    $serie_expe = $pedidos['serie_expe'];
                    $divicion = $pedidos['divicion'];
                    $cajas = $pedidos['cajas'];
                    $fecha_registro = $pedidos['fecha_registro'];
                    $fecha_apertura = $pedidos['fecha_apertura'];
                    $fecha_terminacion = $pedidos['fecha_terminacion'];

                    if (strpos($obs, "'") !== false) {
                        $obs = '';
                    }

                    $sql = "INSERT INTO `tmp_logitrack`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`,
                                                  `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                  `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                  `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`) 
                                          VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                    '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                    '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                    '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs')";
                    $result = $mysqli->query($sql);
                    // tmp_logitrack
                    break;

                case 'OPENLOG':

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
                    
                    $cajas_secas = contar_cajas($mysqli, $pedido, 'S');
                    $cajas_neveras = contar_cajas($mysqli, $pedido, 'F');
                    
                    // $cajas_neveras = $pedidos[0]['cajas_neveras'];
                    // $cajas_secas = $pedidos[0]['cajas_secas'];
                    
                    $kilos_neveras = $pedidos[0]['kilos_neveras'];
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
                    
                    $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                    $result = $mysqli->query($sql);
                    
                    $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','','','','','')";
                    $result = $mysqli->query($sql);
                    break;

                case 'SOLISTICA':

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
                    
                    $cajas_secas = contar_cajas($mysqli, $pedido, 'S');
                    $cajas_neveras = contar_cajas($mysqli, $pedido, 'F');
                    
                    // $cajas_neveras = $pedidos[0]['cajas_neveras'];
                    // $cajas_secas = $pedidos[0]['cajas_secas'];
                    
                    $kilos_neveras = $pedidos[0]['kilos_neveras'];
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

                    $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                    $result = $mysqli->query($sql);
                    break;

                case 'OPENCELTA':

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
                    
                    $cajas_secas = contar_cajas($mysqli, $pedido, 'S');
                    $cajas_neveras = contar_cajas($mysqli, $pedido, 'F');
                    
                    // $cajas_neveras = $pedidos[0]['cajas_neveras'];
                    // $cajas_secas = $pedidos[0]['cajas_secas'];
                    
                    $kilos_neveras = $pedidos[0]['kilos_neveras'];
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

                    $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                    
                    break;
                    
                    case 'OPENPHAREX':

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
                    
                    $cajas_secas = contar_cajas($mysqli, $pedido, 'S');
                    $cajas_neveras = contar_cajas($mysqli, $pedido, 'F');
                    
                    // $cajas_neveras = $pedidos[0]['cajas_neveras'];
                    // $cajas_secas = $pedidos[0]['cajas_secas'];
                    
                    $kilos_neveras = $pedidos[0]['kilos_neveras'];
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

                    $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                    
                    break;
                    
                    case 'OPENPERCOS':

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
                    
                    $cajas_secas = contar_cajas($mysqli, $pedido, 'S');
                    $cajas_neveras = contar_cajas($mysqli, $pedido, 'F');
                    
                    // $cajas_neveras = $pedidos[0]['cajas_neveras'];
                    // $cajas_secas = $pedidos[0]['cajas_secas'];
                    
                    $kilos_neveras = $pedidos[0]['kilos_neveras'];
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

                    $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                    
                    break;
                case 'TCC':
                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    $guia = $pedidos['guia'];
                    $pedido = $pedidos['pedido'];
                    $cod_cliente = $pedidos['cod_cliente'];
                    $nom_cliente = $pedidos['nom_cliente'];
                    $direccion = $pedidos['direccion'];
                    $poblacion = $pedidos['poblacion'];
                    $obs = $pedidos['obs'];
                    $tel = $pedidos['tel'];
                    $valor_declarado = $pedidos['valor_declarado'];
                    $bodega = $pedidos['bodega'];
                    $serie_expe = $pedidos['serie_expe'];
                    $divicion = $pedidos['divicion'];
                    $cajas = $pedidos['cajas'];
                    $fecha_registro = $pedidos['fecha_registro'];
                    $fecha_apertura = $pedidos['fecha_apertura'];
                    $fecha_terminacion = $pedidos['fecha_terminacion'];
                    
                    $url_int = "http://129.146.161.23/BackEnd_Orion/tcc/ws_tcc.php?codped=$pedido";
                    $resp_int = file_get_contents($url_int);
                    $sql = "INSERT INTO `tmp_tcc`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$resp_int')";
                $result = $mysqli->query($sql);
                    break;

                case 'PHLANDFAST':
                    $token_landfast = token_landfast();
    
                    $curl = curl_init();
    
                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);
    
                    $guia = $pedidos['guia'];
                    $pedido = $pedidos['pedido'];
                    $cod_cliente = $pedidos['cod_cliente'];
                    $nom_cliente = $pedidos['nom_cliente'];
                    $direccion = $pedidos['direccion'];
                    $poblacion = $pedidos['poblacion'];
                    $obs = $pedidos['obs'];
                    $tel = $pedidos['tel'];
                    $valor_declarado = $pedidos['valor_declarado'];
                    $bodega = $pedidos['bodega'];
                    $serie_expe = $pedidos['serie_expe'];
                    $divicion = $pedidos['divicion'];
                    $cajas = $pedidos['cajas'];
                    $fecha_registro = $pedidos['fecha_registro'];
                    $fecha_apertura = $pedidos['fecha_apertura'];
                    $fecha_terminacion = $pedidos['fecha_terminacion'];
    
                    $lista_bultos = lista_bultos($mysqli, $pedido, $divicion, $serie_expe);
                    $num_cajas = count($lista_bultos);
                    $lista_bultos = json_encode($lista_bultos);
    
                    $datos_landfast = "{
                        'CodigoPedido': '$guia',
                        'CodigoLineaDistribucion': '$divicion',
                        'Factura': '$pedido',
                        'CodigoClienteOrigen': 'LFPHA',
                        'NombreClienteOrigen': 'PHAREX SA',
                        'DireccionClienteOrigen': 'Parq Ind Alsacia, Av',
                        'TelefonoClienteOrigen': '00000000',
                        'CodigoPoblacionOrigen': '11001000',
                        'CodigoClienteDestino': '$cod_cliente',
                        'NombreClienteDestino': '$nom_cliente',
                        'RequiereFactura': 'true',
                        'DireccionClienteDestino': '$direccion',
                        'TelefonoClienteDestino': '$tel',
                        'CodigoPoblacionDestino': '$poblacion',
                        'CodigoServicio': 1,
                        'ValorDeclarado': $valor_declarado,
                        'Observacion': '$obs',
                        'Piezas': $num_cajas,
                        'Neveras': 0,
                        'Sistemas': 0,
                        'Cajas': 0,
                        'InformacionAdicional': [
                        {
                            'CodigoParametro': 1,
                            'NombreParametro': 'Pedido',
                            'Valor': '$pedido'
                        },
                        {
                            'CodigoParametro': 997,
                            'NombreParametro': 'Fecha cita',
                            'Valor': '2022-01-1'
                        }
                        ],
                        'InformacionEtiqueta': $lista_bultos
                    }";
    
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://www.landfast.net/WsClientes/api/Pharex/IngresarPedido',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $datos_landfast,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            "Authorization: Bearer $token_landfast"
                        ),
                    ));
    
                    $response = curl_exec($curl);
    
                    curl_close($curl);
    
                    $sql = "INSERT INTO `tmp_landfast`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                                `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                                `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                                `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                        VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$response')";
                    $result = $mysqli->query($sql);
    
                    break;

                case 'coordinadora':

                    break;
            }
        }
    }

    if (isset($decodedData['id_cons'])) {

        $id_cons = $decodedData['id_cons'];

        $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='integrado', `fecha_integracion`='$fecha_actual' WHERE `id_cons`='$id_cons'";
        $result = $mysqli->query($sql);

        $sql = "SELECT * FROM bultos_pedido_cab WHERE `id_cons`='$id_cons'";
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
        

        switch ($resultarray[0]['agencia']) {
            case 'TCC':
                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);

                    $guia = $pedidos['guia'];
                    $pedido = $pedidos['pedido'];
                    $cod_cliente = $pedidos['cod_cliente'];
                    $nom_cliente = $pedidos['nom_cliente'];
                    $direccion = $pedidos['direccion'];
                    $poblacion = $pedidos['poblacion'];
                    $obs = $pedidos['obs'];
                    $tel = $pedidos['tel'];
                    $valor_declarado = $pedidos['valor_declarado'];
                    $bodega = $pedidos['bodega'];
                    $serie_expe = $pedidos['serie_expe'];
                    $divicion = $pedidos['divicion'];
                    $cajas = $pedidos['cajas'];
                    $fecha_registro = $pedidos['fecha_registro'];
                    $fecha_apertura = $pedidos['fecha_apertura'];
                    $fecha_terminacion = $pedidos['fecha_terminacion'];
                    
                    $url_int = "http://129.146.161.23/BackEnd_Orion/tcc/ws_tcc.php?codped=$pedido";
                    $resp_int = file_get_contents($url_int);
                    $sql = "INSERT INTO `tmp_tcc`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$resp_int')";
                $result = $mysqli->query($sql);
                    break;
            
            case 'PHAREX':

                $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                $data_pedidos = file_get_contents($url1);
                $pedidos = json_decode($data_pedidos, true);

                $guia = $pedidos['guia'];
                $pedido = $pedidos['pedido'];
                $cod_cliente = $pedidos['cod_cliente'];
                $nom_cliente = $pedidos['nom_cliente'];
                $direccion = $pedidos['direccion'];
                $poblacion = $pedidos['poblacion'];
                $obs = $pedidos['obs'];
                $tel = $pedidos['tel'];
                $valor_declarado = $pedidos['valor_declarado'];
                $bodega = $pedidos['bodega'];
                $serie_expe = $pedidos['serie_expe'];
                $divicion = $pedidos['divicion'];
                $cajas = $pedidos['cajas'];
                $fecha_registro = $pedidos['fecha_registro'];
                $fecha_apertura = $pedidos['fecha_apertura'];
                $fecha_terminacion = $pedidos['fecha_terminacion'];

                if (strpos($obs, "'") !== false) {
                    $obs = '';
                }

                $sql = "INSERT INTO `tmp_logitrack`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`,
                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`) 
                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs')";
                $result = $mysqli->query($sql);
                break;

            case 'OPENLOG':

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
                $codigo_cliente_sol = $pedidos[0]['codigo_cliente_sol'];
                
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

                $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                break;
            case 'OPENPERCOS':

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
                $codigo_cliente_sol = $pedidos[0]['codigo_cliente_sol'];
                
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

                $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                break;
            
            case 'SOLISTICA':
                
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
                if($kilos_secas == 0 && $cajas_secas >0 ){$kilos_secas=1;}
                $serie_expe = 0;
                $cajas = $pedidos_update['cajas'];
                $fecha_registro = $pedidos_update['fecha_registro'];
                $fecha_apertura = $pedidos_update['fecha_apertura'];
                $fecha_terminacion = $pedidos_update['fecha_terminacion'];
                //if($valor_declarado==0){$valor_declarado=2000;}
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
                        "DIVISION" => $codigo_cliente_sol,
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

                $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                break;

            case 'OPENCELTA':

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

                $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                break;
                
            case 'OPENPHAREX':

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

                $sql = "INSERT INTO `tmp_solistica`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                              `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                              `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                              `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                      VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$respuesta')";
                $result = $mysqli->query($sql);
                $sql = "INSERT INTO `datos_auxiliares`(`id_aux`, `cod_pedido`, `peso_frio`, `peso_seco`, `divi_solistica`, `dane`, `codigo_cliente`, `res1`, `res2`, `res3`, `res4`, `res5`) 
                    VALUES (null,'$cod_pedido','$kilos_neveras','$kilos_secas','$codigo_cliente_sol','$dane','$cod_cliente','','','','','')";
                    $result = $mysqli->query($sql);
                break;
            case 'PHLANDFAST':
                    $token_landfast = token_landfast();
    
                    $curl = curl_init();
    
                    $url1 = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                    $data_pedidos = file_get_contents($url1);
                    $pedidos = json_decode($data_pedidos, true);
    
                    $guia = $pedidos['guia'];
                    $pedido = $pedidos['pedido'];
                    $cod_cliente = $pedidos['cod_cliente'];
                    $nom_cliente = $pedidos['nom_cliente'];
                    $direccion = $pedidos['direccion'];
                    $poblacion = $pedidos['poblacion'];
                    $obs = $pedidos['obs'];
                    $tel = $pedidos['tel'];
                    $valor_declarado = $pedidos['valor_declarado'];
                    $bodega = $pedidos['bodega'];
                    $serie_expe = $pedidos['serie_expe'];
                    $divicion = $pedidos['divicion'];
                    $cajas = $pedidos['cajas'];
                    $fecha_registro = $pedidos['fecha_registro'];
                    $fecha_apertura = $pedidos['fecha_apertura'];
                    $fecha_terminacion = $pedidos['fecha_terminacion'];
    
                    $lista_bultos = lista_bultos($mysqli, $pedido, $divicion, $serie_expe);
                    $num_cajas = count($lista_bultos);
                    $lista_bultos = json_encode($lista_bultos);
    
                    $datos_landfast = "{
                        'CodigoPedido': '$guia',
                        'CodigoLineaDistribucion': '$divicion',
                        'Factura': '$pedido',
                        'CodigoClienteOrigen': 'LFPHA',
                        'NombreClienteOrigen': 'PHAREX SA',
                        'DireccionClienteOrigen': 'Parq Ind Alsacia, Av',
                        'TelefonoClienteOrigen': '00000000',
                        'CodigoPoblacionOrigen': '11001000',
                        'CodigoClienteDestino': '$cod_cliente',
                        'NombreClienteDestino': '$nom_cliente',
                        'RequiereFactura': 'true',
                        'DireccionClienteDestino': '$direccion',
                        'TelefonoClienteDestino': '$tel',
                        'CodigoPoblacionDestino': '$poblacion',
                        'CodigoServicio': 1,
                        'ValorDeclarado': $valor_declarado,
                        'Observacion': '$obs',
                        'Piezas': $num_cajas,
                        'Neveras': 0,
                        'Sistemas': 0,
                        'Cajas': 0,
                        'InformacionAdicional': [
                        {
                            'CodigoParametro': 1,
                            'NombreParametro': 'Pedido',
                            'Valor': '$pedido'
                        },
                        {
                            'CodigoParametro': 997,
                            'NombreParametro': 'Fecha cita',
                            'Valor': '2022-01-1'
                        }
                        ],
                        'InformacionEtiqueta': $lista_bultos
                    }";
					
					//echo $datos_landfast;
					//exit();
    
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'http://recursos.landfast.net/WsClientes/api/Pharex/IngresarPedido',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $datos_landfast,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            "Authorization: Bearer $token_landfast"
                        ),
                    ));
    
                    $response = curl_exec($curl);
    
                    curl_close($curl);
    
                    $sql = "INSERT INTO `tmp_landfast`(`id_cons`, `id`, `guia`, `cod_cliente`, `desc_cliente`, `codigo_pedido`, `direccion`, 
                                                                `estado`, `subestado`, `foto1`, `poblacion`, `bodega`, `divicion`, `fecha_pedido`,
                                                                `valor_declarado`, `num_cajas`, `serie_expedicion`, `fecha_registro`, `fecha_apertura`,
                                                                `fecha_terminacion`, `fecha_salida`, `fecha_asigna`, `fecha_entrega`, `obv_entrega`,respuesta) 
                                                        VALUES (null,'','$remesa','$cod_cliente','$nom_cliente','$cod_pedido','$direccion',
                                                                '','','','$poblacion','$bodega','$divicion','$fecha_registro',
                                                                '$valor_declarado','$cajas_sistema','$serie_expe','$fecha_registro','$fecha_apertura',
                                                                '$fecha_terminacion','$fecha_registro','$fecha_integracion','','$obs','$response')";
                    $result = $mysqli->query($sql);
    
                    break;

            case 'coordinadora':

                break;
        }
    }


}

if ($metodo == 'DELETE') {
}