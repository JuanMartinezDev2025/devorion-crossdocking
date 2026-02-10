<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

function registros_usuario_by_bulto($mysqli, $user, $cod_bulto)
{

    $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$cod_bulto";
    $data_pedidos = file_get_contents($url);
    $pedidos = json_decode($data_pedidos, true);

    $cod_pedidos = $pedidos[0]['pedido'];

    $sql = "INSERT INTO `registro_bulto_pedido`(`id_cons`, `cod_pedido`, `cod_bulto`, `username`, `fecha_hora`) 
                                        VALUES (null,'$cod_pedidos','$cod_bulto','$user',CURRENT_TIMESTAMP)";
    $mysqli->query($sql);
}

function veri_pedido_bulto($mysqli, $cod_pedido)
{
    $sql = "SELECT * FROM bultos_pedido_cab WHERE cod_pedido = '$cod_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function consul_bulto($mysqli, $bulto)
{
    $sql = "SELECT * FROM bultos_pedido_lin WHERE cod_bulto = '$bulto'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    if (empty($resultarray)) {
        return true;
    } else {
        return false;
    }
}

function consul_copia_bulto($mysqli, $bulto)
{
    $sql = "SELECT * FROM bultos_adicionales WHERE cod_bulto_original = '$bulto'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    if (empty($resultarray)) {
        return false;
    } else {
        return $resultarray;
    }
}

function consul_pedido_by_id($mysqli, $id_pedido)
{
    $sql = "SELECT * FROM bultos_pedido_cab WHERE id_cons = '$id_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function consul_cant_bultos_by_pedido($mysqli, $cod_pedido)
{
    $sql = "SELECT COUNT(cod_pedido) as suma_cant FROM bultos_pedido_lin WHERE cod_pedido = '$cod_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray = $key['suma_cant'];
    }

    return $resultarray;
}

function consul_cont_cajas($mysqli, $cod_pedido)
{
    $sql = "SELECT
                bultos_pedido_cab.`cod_pedido`,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'S' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as S,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'F' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as F,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'E' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as E,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '6' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex6,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '15' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex15,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '30' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex30
            FROM bultos_pedido_cab
            WHERE bultos_pedido_cab.id_cons = '$cod_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function verificar_agencia_ruta($mysqli, $ruta, $agencia)
{
    $sql = "SELECT
        bultos_rutas_agencias_pedidos_cab.`id_cons`, 
        bultos_rutas_agencias_pedidos_cab.`ruta`, 
        bultos_rutas_agencias_pedidos_cab.`vehiculo`,
        bultos_rutas_agencias_pedidos_cab.`agencia`, 
        bultos_rutas_agencias_pedidos_cab.`num_sello`, 
        bultos_rutas_agencias_pedidos_cab.`fecha_servicio`, 
        bultos_rutas_agencias_pedidos_cab.`fecha_asignacion`, 
        bultos_rutas_agencias_pedidos_cab.`estado`,
        bultos_rutas_agencias_pedidos_lin.remesa
        FROM bultos_rutas_agencias_pedidos_cab
        INNER JOIN bultos_rutas_agencias_pedidos_lin ON bultos_rutas_agencias_pedidos_cab.id_cons = bultos_rutas_agencias_pedidos_lin.ruta
        WHERE bultos_rutas_agencias_pedidos_cab.agencia = '$agencia' AND bultos_rutas_agencias_pedidos_cab.ruta = '$ruta' AND bultos_rutas_agencias_pedidos_cab.estado = '1'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

if ($metodo == 'GET') {
    if (isset($_GET['cod_pedido'])) {

        $cod_pedido = $_GET['cod_pedido'];

        $sql = "SELECT * FROM bultos_pedido_cab WHERE cod_pedido = '$cod_pedido'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);
    }
    if (isset($_GET['bulto'])) {
        //Url Para devolver datos bulto

        $datos_orion = file_get_contents($url);
        $jsonstring = json_decode($datos_orion, true);
        echo json_encode($jsonstring);
    }
    if (isset($_GET['bulto_repetido'])) {
        $bulto = $_GET['bulto_repetido'];

        // $sql="SELECT * FROM bultos_pedido WHERE num_bulto = '$bulto' AND cod_pedido = '$cod_pedido'";
        $sql = "SELECT * FROM bultos_pedido_lin WHERE cod_bulto = '$bulto'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        if (empty($resultarray)) {
            echo 200;
        } else {
            echo 400;
        }
    }
    if (isset($_GET['bulto_abierto'])) {

        $sql = "SELECT * FROM bultos_pedido_cab WHERE confirmacion_pedido = 'lectura'";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i = 0;
        foreach ($result as $key) {

            $cajas_fisica = consul_cant_bultos_by_pedido($mysqli, $key['cod_pedido']);

            $id_pedido = $key["id_cons"];
            $cod_pedido = $key['cod_pedido'];

            if ($key['ver_masivo'] == '') {
                $accionBoton = 'disabled';
                $accionBoton_cargar = '';
            } else {
                $accionBoton = '';
                $accionBoton_cargar = 'disabled';
            }

            switch ($key['cajas_sistema'] == $cajas_fisica) {
                case true:
                    $boton_cierre = "<button data-toggle='modal' data-target='#cerrar_pedido_modal' class='btn btn-primary btn-sm $accionBoton' onclick='cerrar_pedido($id_pedido, 1)'>Cerrar</button>";
                    break;

                case false:
                    $boton_cierre = "<button data-toggle='modal' data-target='#cerrar_pedido_modal' class='btn btn-danger btn-sm $accionBoton' onclick='cerrar_pedido($id_pedido, 0)'>Cerrar</button>";
                    break;
            }

            $boton_total_bultos = "<button data-toggle='modal' data-target='#cargar_bulto_total' class='btn btn-warning btn-sm $accionBoton_cargar' onclick='id_total_bultos(`$cod_pedido`)'>Cargar</button>";

            $resultarray[$i]['id_cons'] = $key['id_cons'];
            $resultarray[$i]['cod_pedido'] = $key['cod_pedido'];
            $resultarray[$i]['remesa'] = $key['remesa'];
            $resultarray[$i]['cliente'] = $key['cliente'];
            $resultarray[$i]['agencia'] = $key['agencia'];
            $resultarray[$i]['cajas_sistema'] = $key['cajas_sistema'];
            $resultarray[$i]['cajas_fisica'] = consul_cant_bultos_by_pedido($mysqli, $key['cod_pedido']);
            $resultarray[$i]['boton'] = $boton_cierre;
            $resultarray[$i]['boton_todos'] = $boton_total_bultos;
            $i++;
        }

        echo json_encode($resultarray);
    }
    if (isset($_GET['cal_vd'])) {

        $id_pedido = $_GET['id_pedido_vd'];
        $tipo_ruta = $_GET['tipo_ruta'];
        $valor_factura = $_GET['valor_factura'];
        $valor_total = 0;

        $sql = "SELECT * FROM bultos_pedido_cab WHERE id_cons = '$id_pedido'";
        $query = mysqli_query($mysqli, $sql) or die('Error en consulta' . mysqli_error($mysqli));
        $data  = mysqli_fetch_assoc($query);

        $division = $data['division'];
        $cajas_fisicas = $data['cajas_fisica'];
        $remesa = $data['remesa'];

        $consul_division = "SELECT * FROM divisiones_ip6 WHERE divisiones_ip6.CODDIV = '$division'";
        $datos_divisiones = mysqli_query($mysqli, $consul_division) or die('Error en consulta' . mysqli_error($mysqli));
        $data_cal_vd  = mysqli_fetch_assoc($datos_divisiones);

        // $consul_remesa = "SELECT * FROM bultos_calcu_cajas WHERE remesa = '$remesa'";
        // $datos_cajas = mysqli_query($mysqli, $consul_remesa) or die('Error en consulta' . mysqli_error($mysqli));
        // $datos_cajas_array  = mysqli_fetch_assoc($datos_cajas);

        // switch ($data_cal_vd['tipo_valor_declarado']) {
        //     case 'caja_fria':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 $valor_total = $datos_cajas_array['f'] * $data_cal_vd['valor'];
        //                 break;

        //             case 'urbano':
        //                 $valor_total = $datos_cajas_array['f'] * $data_cal_vd['valor'];
        //                 break;

        //             case 'general':
        //                 $valor_total = $datos_cajas_array['f'] * $data_cal_vd['valor'];
        //                 break;
        //         }
        //         break;

        //     case 'caja_global':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 $valor_total = ($datos_cajas_array['s'] + $datos_cajas_array['f']) * $data_cal_vd['valor'];
        //                 break;

        //             case 'urbano':
        //                 $valor_total = ($datos_cajas_array['s'] + $datos_cajas_array['f']) * $data_cal_vd['valor'];
        //                 break;

        //             case 'general':
        //                 $valor_total = ($datos_cajas_array['s'] + $datos_cajas_array['f']) * $data_cal_vd['valor'];
        //                 break;
        //         }
        //         break;

        //     case 'caja_seca':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 $valor_total = $datos_cajas_array['s'] * $data_cal_vd['valor'];
        //                 break;

        //             case 'urbano':
        //                 $valor_total = $datos_cajas_array['s'] * $data_cal_vd['valor'];
        //                 break;

        //             case 'general':
        //                 $valor_total = $datos_cajas_array['s'] * $data_cal_vd['valor'];
        //                 break;
        //         }
        //         break;

        //     case 'pedido':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;

        //             case 'urbano':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;

        //             case 'general':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;
        //         }
        //         break;

        //     case 'valor_factura':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 if ($data_cal_vd['valor'] == '0') {
        //                     $valor_total = $data_cal_vd['valor'];
        //                 } else {
        //                     $valor_total = $valor_factura * ($data_cal_vd['valor'] / 100);
        //                 }
        //                 break;

        //             case 'urbano':
        //                 if ($data_cal_vd['valor'] == '0') {
        //                     $valor_total = $data_cal_vd['valor'];
        //                 } else {
        //                     $valor_total = $valor_factura * ($data_cal_vd['valor'] / 100);
        //                 }
        //                 break;

        //             case 'general':
        //                 if ($data_cal_vd['valor'] == '0') {
        //                     $valor_total = $data_cal_vd['valor'];
        //                 } else {
        //                     $valor_total = $valor_factura * ($data_cal_vd['valor'] / 100);
        //                 }
        //                 break;
        //         }
        //         break;

        //     case 'pedido_factura':
        //         switch ($data_cal_vd['tipo_ubicacion']) {
        //             case 'nacional':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;

        //             case 'urbano':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;

        //             case 'general':
        //                 $valor_total = $data_cal_vd['valor'];
        //                 break;
        //         }
        //         break;
        // }

        if ($data_cal_vd['proceso'] == 'S') {
            // echo "bandera1";
            if ($tipo_ruta == 'bogota') {
                $valor_total = $data_cal_vd['valor_bogota'] * $cajas_fisicas;
            } else if ($tipo_ruta == 'nacional') {
                $valor_total = $data_cal_vd['valor_nacional'] * $cajas_fisicas;
            } else if ($tipo_ruta == 'general') {
                $valor_total = $data_cal_vd['valor_general'] * $cajas_fisicas;
            }
        } else if ($data_cal_vd['proceso'] == 'N') {
            $valor_total = $data_cal_vd['valor_general'];
        } else if ($data_cal_vd['proceso'] == 'G') {
            $valor_total = $data_cal_vd['valor_general'];
        } else {
            $valor_total = $data['importe'];
        }

        echo $valor_total;
    }

    if(isset($_GET['lista_rutas'])){
        $sql="SELECT * FROM bultos_rutas_agencias_pedidos_cab WHERE estado = '1'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach($result as $key){
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);
    }
}

if ($metodo == 'POST') {
    if ($_POST['bultocode']) {

        $bultocode = $_POST['bultocode'];
        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bultocode";
        $data_pedidos = file_get_contents($url);
        $pedidos = json_decode($data_pedidos, true);

        if ($pedidos[0]['total_bultos'] <= '20') {
            echo 300;
        } else {

            //consulta
            $cod_pedido = $pedidos[0]['pedido'];
            $cod_bulto = $pedidos[0]['bulto'];
            $num_bulto = $pedidos[0]['nro_bulto'];
            $direccion = $pedidos[0]['direccion'];
            $total_bulto = $pedidos[0]['total_bultos'];
            $cod_remesa = $pedidos[0]['remesa'];
            $cod_cliente = $pedidos[0]['cliente'];
            $agencia = $pedidos[0]['agencia'];
            $bodega = $pedidos[0]['bodega'];
            $tipob = $pedidos[0]['tipob'];
            $caja = $pedidos[0]['caja'];

            $importe = $pedidos[0]['importe'];
            $poblacion = $pedidos[0]['poblacion'];
            $fec_pedido = $pedidos[0]['fec_pedido'];
            $obs = $pedidos[0]['obs'];
            $division = $pedidos[0]['division'];

            $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                      VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','$caja','$username',CURRENT_TIMESTAMP,'')";
            $result = $mysqli->query($sql);

            $cant_cajas = consul_cant_bultos_by_pedido($mysqli, $cod_pedido);

            $veri_pedido_bulto = veri_pedido_bulto($mysqli, $cod_pedido);
            if (!empty($veri_pedido_bulto)) {

                $sql1 = "UPDATE `bultos_pedido_cab` SET `cajas_fisica`='$cant_cajas', `fecha_lectura`=CURRENT_TIMESTAMP WHERE `cod_pedido`='$cod_pedido'";

                $result2 = $mysqli->query($sql1);
            } else {
                $sql1 = "INSERT INTO `bultos_pedido_cab`(`id_cons`, `cod_pedido`, `remesa`, `cliente`, `agencia`, `direccion`, `bodega`,`fecha_lectura`,`cajas_sistema`, `cajas_fisica`,`confirmacion_pedido`,`division`, `poblacion`, `importe`, `fecha_pedido`, `observaciones`, `valor_declarado`) 
                                            VALUES (null,'$cod_pedido','$cod_remesa','$cod_cliente','$agencia', '$direccion', '$bodega', CURRENT_TIMESTAMP,'$total_bulto','1','lectura','$division','$poblacion','$importe','$fec_pedido','$obs', '')";
                $result2 = $mysqli->query($sql1);
            }

            registros_usuario_by_bulto($mysqli, $username, $cod_bulto);

            if (!$result || !$result2) {
                echo 400;
            } else {
                echo 200;
            }
        }
    }
}

if ($metodo == 'PUT') {

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    if (isset($decodedData['cerrar_pedido'])) {

        $id_pedido = $decodedData['id_pedido'];
        $observacion = $decodedData['observacion'];
        $ruta_pedido = $decodedData['ruta_pedido'];
        $locacion_valor_declarado = $decodedData['locacion_valor_declarado'];

        $cambio_agencia = $decodedData['cambio_agencia'];
        $valor_declarado_cierre_pedido = $decodedData['valor_declarado_cierre_pedido'];
        $obs_ruta = $observacion . '?' . $ruta_pedido;

        $cod_pedido = consul_pedido_by_id($mysqli, $id_pedido);

        $remesa = $cod_pedido[0]['remesa'];
        $pedido = $cod_pedido[0]['cod_pedido'];
        $agencia_original = $cod_pedido[0]['agencia'];

        $sql1 = "INSERT INTO `registro_bulto_pedido`(`id_cons`, `cod_pedido`, `cod_bulto`, `username`, `fecha_hora`) 
                                            VALUES (null,'$pedido','','$username',CURRENT_TIMESTAMP)";
        $mysqli->query($sql1);

        $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='cerrado', `fecha_cierre`=CURRENT_TIMESTAMP, `observacion_cierre`='$observacion' WHERE `id_cons`='$id_pedido'";
        $result = $mysqli->query($sql);

        $verificar_agencia_ruta = verificar_agencia_ruta($mysqli, $ruta_pedido, $agencia_original);

        if ($agencia_original != $cambio_agencia) {
            if (empty($verificar_agencia_ruta)) {

                $update_agencia_ruta_cab = "UPDATE `bultos_rutas_agencias_pedidos_cab` SET `agencia` = '$cambio_agencia' WHERE `ruta` = '$ruta_pedido' AND estado = '1'";
                $mysqli->query($update_agencia_ruta_cab);

                $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='cerrado', `fecha_cierre`=CURRENT_TIMESTAMP, 
                    `observacion_cierre`='$obs_ruta', `importe`='$valor_declarado_cierre_pedido', `valor_declarado` = '$locacion_valor_declarado', reser3='0' WHERE `id_cons`='$id_pedido'";
                $result = $mysqli->query($sql);

                $datos_calculos = consul_cont_cajas($mysqli, $id_pedido);

                $S = $datos_calculos[0]['S'];
                $F = $datos_calculos[0]['F'];
                $E = $datos_calculos[0]['E'];
                $ecoflex6 = $datos_calculos[0]['ecoflex6'];
                $ecoflex15 = $datos_calculos[0]['ecoflex15'];
                $ecoflex30 = $datos_calculos[0]['ecoflex30'];

                $sql = "SELECT id_cons FROM bultos_rutas_agencias_pedidos_cab WHERE `agencia` = '$cambio_agencia' AND `ruta` = '$ruta_pedido' AND estado = '1'";
                $query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
                $datos = mysqli_fetch_array($query);
                $id_cons_cap = $datos['id_cons'];

                $insert_agencia_ruta_lin = "INSERT INTO `bultos_rutas_agencias_pedidos_lin`(`id_cons`, `ruta`, `pedido`, `remesa`, `estado`, `fecha_insert`, `fecha_proceso`) VALUES 
                                                                                           (null,'$id_cons_cap','$pedido','$remesa','0',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)";
                $mysqli->query($insert_agencia_ruta_lin);

                $insert_calculo = "INSERT INTO `bultos_calcu_cajas`(`id_cons`, `remesa`, `s`, `f`, `e`, `ecoflex6`, `ecoflex15`, `ecoflex30`) VALUES 
                                                                    (null,'$remesa','$S','$F','$E','$ecoflex6','$ecoflex15','$ecoflex30')";
                $result2 = $mysqli->query($insert_calculo);

                if (!$result || !$result2) {
                    echo 400;
                } else {
                    echo 200;
                }
            } else {
                echo 300;
            }
        } else {
            $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='cerrado', `fecha_cierre`=CURRENT_TIMESTAMP, 
                    `observacion_cierre`='$obs_ruta', `importe`='$valor_declarado_cierre_pedido', `valor_declarado` = '$locacion_valor_declarado', reser3='0' WHERE `id_cons`='$id_pedido'";
            $result = $mysqli->query($sql);

            $datos_calculos = consul_cont_cajas($mysqli, $id_pedido);

            $S = $datos_calculos[0]['S'];
            $F = $datos_calculos[0]['F'];
            $E = $datos_calculos[0]['E'];
            $ecoflex6 = $datos_calculos[0]['ecoflex6'];
            $ecoflex15 = $datos_calculos[0]['ecoflex15'];
            $ecoflex30 = $datos_calculos[0]['ecoflex30'];

            $sql = "SELECT id_cons FROM bultos_rutas_agencias_pedidos_cab WHERE `agencia` = '$cambio_agencia' AND `ruta` = '$ruta_pedido' AND estado = '1'";
            $query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
            $datos = mysqli_fetch_array($query);
            $id_cons_cap = $datos['id_cons'];

            $insert_agencia_ruta_lin = "INSERT INTO `bultos_rutas_agencias_pedidos_lin`(`id_cons`, `ruta`, `pedido`, `remesa`, `estado`, `fecha_insert`, `fecha_proceso`) VALUES 
                                                                                           (null,'$id_cons_cap','$pedido','$remesa','0',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)";
            $mysqli->query($insert_agencia_ruta_lin);

            $insert_calculo = "INSERT INTO `bultos_calcu_cajas`(`id_cons`, `remesa`, `s`, `f`, `e`, `ecoflex6`, `ecoflex15`, `ecoflex30`) VALUES 
                                                                    (null,'$remesa','$S','$F','$E','$ecoflex6','$ecoflex15','$ecoflex30')";
            $result2 = $mysqli->query($insert_calculo);

            if (!$result || !$result2) {
                echo 400;
            } else {
                echo 200;
            }
        }
    }

    if (isset($decodedData['cargue_masivo'])) {

        $id_pedido = $decodedData['id_pedido'];
        $num_fisicas = $decodedData['num_fisicas'];

        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?pedido=$id_pedido";
        $data_pedidos = file_get_contents($url);
        $bultos = json_decode($data_pedidos, true);

        $sql1 = "INSERT INTO `registro_bulto_pedido`(`id_cons`, `cod_pedido`, `cod_bulto`, `username`, `fecha_hora`) 
                                            VALUES (null,'$id_pedido','','$username',CURRENT_TIMESTAMP)";
        $mysqli->query($sql1);

        $sql = "UPDATE `bultos_pedido_cab` SET `ver_masivo`='realizado', cajas_fisica = '$num_fisicas' WHERE `cod_pedido`='$id_pedido'";
        $result = $mysqli->query($sql);

        foreach ($bultos as $key) {

            $pedido = $key['pedido'];
            $agencia = $key['agencia'];
            $cod_bulto = $key['bulto'];
            $num_bulto = $key['nro_bulto'];
            $tipo = $key['tipob'];
            $caja = $key['caja'];

            $ver_bulto = consul_bulto($mysqli, $cod_bulto);

            if ($ver_bulto) {
                $insertar_bulto = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) VALUES 
                                                                (null,'$pedido','$agencia','$cod_bulto','$num_bulto','$tipo','$caja','$username',CURRENT_TIMESTAMP,'')";
                $mysqli->query($insertar_bulto);
            }

            $consul_copia_bulto = consul_copia_bulto($mysqli, $cod_bulto);

            if ($consul_copia_bulto != false) {

                // var_dump($consul_copia_bulto);

                foreach ($consul_copia_bulto as $key1) {

                    $bulto_copia = $key1["cod_bulto_copia"];

                    $insertar_bulto_copia = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) VALUES 
                                                                (null,'$pedido','$agencia','$bulto_copia','$num_bulto','$tipo','$caja','$username',CURRENT_TIMESTAMP,'')";
                    $mysqli->query($insertar_bulto_copia);
                }
            }
        }


        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }
}

if ($metodo == 'DELETE') {
}
