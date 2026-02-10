<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
$fecha_actual = date('Y-m-d H:i:s');

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

function consul_bulto($cod_bulto)
{
    $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$cod_bulto";
    $data_pedidos = file_get_contents($url);
    return json_decode($data_pedidos, true);
}

function veri_copia_bulto($mysqli, $cod_bulto)
{
    $sql = "SELECT * FROM bultos_adicionales WHERE cod_bulto_copia = '$cod_bulto'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function consul_bultos_cab($mysqli, $ruta, $agencia)
{
    echo $sql = "SELECT * FROM bultos_rutas_agencias_pedidos_cab WHERE ruta = '$ruta' AND agencia = '$agencia'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray[0]['id_cons'];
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
        $resultarray[] = $key;
    }

    return $resultarray[0]['suma_cant'];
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
    if (isset($_GET['pedido_consul'])) {

        $bulto = $_GET['pedido_consul'];

        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bulto";
        $data_pedidos = file_get_contents($url);
        $pedidos = json_decode($data_pedidos, true);

        $cod_pedido = $pedidos[0]['pedido'];
        $agencia = $pedidos[0]['agencia'];

        $sql = "SELECT * FROM bultos_pedido_cab WHERE cod_pedido = '$cod_pedido' AND agencia = '$agencia'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);
    }
    
    if (isset($_GET['bultos_consul'])) {

        $bulto = $_GET['bultos_consul'];

        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bulto";
        $data_pedidos = file_get_contents($url);
        $pedidos = json_decode($data_pedidos, true);

        if (!empty($pedidos)) {
            $cod_pedido = $pedidos[0]['pedido'];
            $agencia = $pedidos[0]['agencia'];

            $sql = "SELECT * FROM bultos_pedido_lin WHERE cod_pedido = '$cod_pedido' AND agencia = '$agencia'";
            $result = $mysqli->query($sql);
            $resultarray = array();
            foreach ($result as $key) {
                $resultarray[] = $key;
            }

            echo json_encode($resultarray);
        } else {
            $veri_copia_bulto = veri_copia_bulto($mysqli, $bulto);

            $bulto_original = $veri_copia_bulto[0]['cod_bulto_original'];

            $url1 = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bulto_original";
            $data_pedidos1 = file_get_contents($url1);
            $pedidos1 = json_decode($data_pedidos1, true);

            $cod_pedido = $pedidos1[0]['pedido'];
            $agencia = $pedidos1[0]['agencia'];

            $sql = "SELECT * FROM bultos_pedido_lin WHERE cod_pedido = '$cod_pedido' AND agencia = '$agencia'";
            $result = $mysqli->query($sql);
            $resultarray = array();
            foreach ($result as $key) {
                $resultarray[] = $key;
            }

            echo json_encode($resultarray);
        }
    }
    if (isset($_GET['bulto'])) {
        //Url Para devolver datos bulto
        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bultocode";
        $datos_orion = file_get_contents($url);
        $jsonstring = json_decode($datos_orion, true);
        echo json_encode($jsonstring);
    }
    if (isset($_GET['bulto_repetido'])) {
        $bulto = $_GET['bulto_repetido'];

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

            switch ($key['cajas_sistema'] == $cajas_fisica) {
                case true:
                    $boton_cierre = "<button data-toggle='modal' data-target='#cerrar_pedido_modal' class='btn btn-primary' onclick='cerrar_pedido($id_pedido, 1)'>Cerrar</button>";
                    break;

                case false:
                    $boton_cierre = "<button data-toggle='modal' data-target='#cerrar_pedido_modal' class='btn btn-danger' onclick='cerrar_pedido($id_pedido, 0)'>Cerrar</button>";
                    break;
            }

            $resultarray[$i]['id_cons'] = $key['id_cons'];
            $resultarray[$i]['cod_pedido'] = $key['cod_pedido'];
            $resultarray[$i]['remesa'] = $key['remesa'];
            $resultarray[$i]['cliente'] = $key['cliente'];
            $resultarray[$i]['agencia'] = $key['agencia'];
            $resultarray[$i]['cajas_sistema'] = $key['cajas_sistema'];
            $resultarray[$i]['cajas_fisica'] = consul_cant_bultos_by_pedido($mysqli, $key['cod_pedido']);
            $resultarray[$i]['boton'] = $boton_cierre;
            $i++;
        }

        echo json_encode($resultarray);
    }
    if (isset($_GET['ver_cod_pedido'])) {

        $ver_cod_pedido = $_GET['ver_cod_pedido'];
        $ver_bulto_pedido = $_GET['ver_bulto_pedido'];
        $agencia_actual = $_GET['agencia_actual'];

        $consul_bulto = consul_bulto($ver_bulto_pedido);
        $pedido_bulto_server = $consul_bulto[0]['pedido'];
        $agencia = $consul_bulto[0]['agencia'];

        $veri_copia_bulto = veri_copia_bulto($mysqli, $ver_bulto_pedido);

        if ($pedido_bulto_server == $ver_cod_pedido && $agencia_actual == $agencia) {
            echo 200;
        } else {
            if (!empty($veri_copia_bulto)) {
                echo 200;
            } else {
                echo 400;
            }
        }
    }

    if (isset($_GET['verificar_caja_fria'])) {

        $bultocode = $_GET['bulto_caja_fria'];

        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bultocode";
        $datos_orion = file_get_contents($url);
        $jsonstring = json_decode($datos_orion, true);

        echo $jsonstring[0]['caja'];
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

        $consul_division = "SELECT * FROM divisiones_ip6 WHERE CODDIV = '$division'";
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

    if(isset($_GET['id_pedido'])){

        $id_cons = $_GET['id_pedido'];

        $sql="SELECT * FROM bultos_pedido_cab cab, divisiones_ip6 divp WHERE cab.division = divp.CODDIV AND cab.id_cons = '$id_cons'";
        $datos_cajas = mysqli_query($mysqli, $sql) or die('Error en consulta' . mysqli_error($mysqli));
        $datos_cajas_array  = mysqli_fetch_assoc($datos_cajas);

        echo json_encode($datos_cajas_array);
    }
}

if ($metodo == 'POST') {
    if ($_POST['bultocode']) {

        $bultocode = $_POST['bultocode'];
        $tipo_ecoflex = $_POST['tipo_ecoflex'];
        $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bultocode";
        $data_pedidos = file_get_contents($url);
        $pedidos = json_decode($data_pedidos, true);

        if (empty($pedidos)) {
            //consulta
            $cod_pedido = $pedidos[0]['pedido'];
            $cod_bulto = $pedidos[0]['bulto'];
            $num_bulto = $pedidos[0]['nro_bulto'];
            $direccion = $pedidos[0]['direccion'];
            $bodega = $pedidos[0]['bodega'];
            $total_bulto = $pedidos[0]['total_bultos'];
            $cod_remesa = $pedidos[0]['remesa'];
            $cod_cliente = $pedidos[0]['cliente'];
            $agencia = $pedidos[0]['agencia'];
            $tipob = $pedidos[0]['tipob'];
            $caja = $pedidos[0]['caja'];

            $importe = $pedidos[0]['importe'];
            $poblacion = $pedidos[0]['poblacion'];
            $fec_pedido = $pedidos[0]['fec_pedido'];
            $obs = $pedidos[0]['obs'];
            $division = $pedidos[0]['division'];

            if ($tipo_ecoflex != '') {
                $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','E','$username','$fecha_actual','$tipo_ecoflex')";
            } else {
                $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','$caja','$username','$fecha_actual','')";
            }

            // $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
            //                               VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','$caja','$username','$fecha_actual','')";
            $result = $mysqli->query($sql);

            $cant_cajas = consul_cant_bultos_by_pedido($mysqli, $cod_pedido);

            $veri_pedido_bulto = veri_pedido_bulto($mysqli, $cod_pedido);
            if (!empty($veri_pedido_bulto)) {
                $sql1 = "UPDATE `bultos_pedido_cab` SET `cajas_fisica`='$cant_cajas', `fecha_lectura`='$fecha_actual' WHERE `cod_pedido`='$cod_pedido'";

                $result2 = $mysqli->query($sql1);
            } else {
                $sql1 = "INSERT INTO `bultos_pedido_cab`(`id_cons`, `cod_pedido`, `remesa`, `cliente`, `agencia`, `direccion`, `bodega`,`fecha_lectura`,`cajas_sistema`, `cajas_fisica`,`confirmacion_pedido`, `division`, `poblacion`, `importe`, `fecha_pedido`, `observaciones`, `valor_declarado`) 
                                                VALUES (null,'$cod_pedido','$cod_remesa','$cod_cliente','$agencia', '$direccion', '$bodega', '$fecha_actual','$total_bulto','1','lectura','$division','$poblacion','$importe','$fec_pedido','$obs', '')";
                $result2 = $mysqli->query($sql1);
            }

            // registros_usuario_by_bulto($mysqli, $username, $cod_bulto);

            if (!$result || !$result2) {
                echo 400;
            } else {
                echo 200;
            }
        } else {

            $veri_copia_bulto = veri_copia_bulto($mysqli, $bultocode);
            if (empty($veri_copia_bulto)) {
                $bulto_original = $bultocode;
            } else {
                $bulto_original = $veri_copia_bulto[0]['cod_bulto_original'];
            }

            $url1 = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bulto_original";
            $data_pedidos1 = file_get_contents($url1);
            $pedidos1 = json_decode($data_pedidos1, true);

            $cod_pedido = $pedidos1[0]['pedido'];
            $cod_bulto = $pedidos1[0]['bulto'];
            $num_bulto = $pedidos1[0]['nro_bulto'];
            $direccion = $pedidos1[0]['direccion'];
            $bodega = $pedidos1[0]['bodega'];
            $total_bulto = $pedidos1[0]['total_bultos'];
            $cod_remesa = $pedidos1[0]['remesa'];
            $cod_cliente = $pedidos1[0]['cliente'];
            $agencia = $pedidos1[0]['agencia'];
            $tipob = $pedidos1[0]['tipob'];
            $caja = $pedidos1[0]['caja'];

            $importe = $pedidos1[0]['importe'];
            $poblacion = $pedidos1[0]['poblacion'];
            $fec_pedido = $pedidos1[0]['fec_pedido'];
            $obs = $pedidos1[0]['obs'];
            $division = $pedidos1[0]['division'];

            if ($tipo_ecoflex != '') {
                $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','E','$username','$fecha_actual','$tipo_ecoflex')";
            } else {
                $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$cod_bulto','$num_bulto','$tipob','$caja','$username','$fecha_actual','')";
            }

            // $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
            //                               VALUES (null,'$cod_pedido','$agencia','$bultocode','$num_bulto','$tipob','$caja','$username','$fecha_actual','')";
            $result = $mysqli->query($sql);

            $cant_cajas = consul_cant_bultos_by_pedido($mysqli, $cod_pedido);

            $veri_pedido_bulto = veri_pedido_bulto($mysqli, $cod_pedido);
            if (!empty($veri_pedido_bulto)) {

                $sql1 = "UPDATE `bultos_pedido_cab` SET `cajas_fisica`='$cant_cajas', `fecha_lectura`='$fecha_actual' WHERE `cod_pedido`='$cod_pedido'";

                $result2 = $mysqli->query($sql1);
            } else {
                $sql1 = "INSERT INTO `bultos_pedido_cab`(`id_cons`, `cod_pedido`, `remesa`, `cliente`, `agencia`, `direccion`, `bodega`,`fecha_lectura`,`cajas_sistema`, `cajas_fisica`,`confirmacion_pedido`, `division`, `poblacion`, `importe`, `fecha_pedido`, `observaciones`, `valor_declarado`) 
                                                VALUES (null,'$cod_pedido','$cod_remesa','$cod_cliente','$agencia', '$direccion', '$bodega', '$fecha_actual','$total_bulto','1','lectura','$division','$poblacion','$importe','$fec_pedido','$obs', '')";
                $result2 = $mysqli->query($sql1);
            }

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

    $id_pedido = $decodedData['id_pedido'];
    $observacion = $decodedData['observacion'];
    $ruta_pedido = $decodedData['ruta_pedido'];
    $locacion_valor_declarado = $decodedData['locacion_valor_declarado'];

    $cambio_agencia = $decodedData['cambio_agencia'];
    $valor_declarado_cierre_pedido = $decodedData['valor_declarado_cierre_pedido'];
    $obs_ruta = $observacion . '?' . $ruta_pedido;

    $datos_cabecera = consul_pedido_by_id($mysqli, $id_pedido);

    $remesa = $datos_cabecera[0]['remesa'];
    $pedido = $datos_cabecera[0]['cod_pedido'];
    $agencia_original = $datos_cabecera[0]['agencia'];

    // $verificar_agencia_ruta = verificar_agencia_ruta($mysqli, $ruta_pedido, $agencia_original);

    // if ($agencia_original != $cambio_agencia) {
        // if (empty($verificar_agencia_ruta)) {

            $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='cerrado', `fecha_cierre`='$fecha_actual', 
                `observacion_cierre`='$obs_ruta', `importe`='$valor_declarado_cierre_pedido', `valor_declarado` = '$locacion_valor_declarado', reser3='0' WHERE `id_cons`='$id_pedido'";
            $result = $mysqli->query($sql);

            $datos_calculos = consul_cont_cajas($mysqli, $id_pedido);

            $S = $datos_calculos[0]['S'];
            $F = $datos_calculos[0]['F'];
            $E = $datos_calculos[0]['E'];
            $ecoflex6 = $datos_calculos[0]['ecoflex6'];
            $ecoflex15 = $datos_calculos[0]['ecoflex15'];
            $ecoflex30 = $datos_calculos[0]['ecoflex30'];

            $insert_agencia_ruta_lin = "INSERT INTO `bultos_rutas_agencias_pedidos_lin`(`id_cons`, `ruta`, `pedido`, `remesa`, `estado`,`fecha_insert`, `fecha_proceso`) VALUES 
                                                                                       (null,'$ruta_pedido','$pedido','$remesa','0','$fecha_actual','$fecha_actual')";
            $mysqli->query($insert_agencia_ruta_lin);

            $insert_calculo = "INSERT INTO `bultos_calcu_cajas`(`id_cons`, `remesa`, `s`, `f`, `e`, `ecoflex6`, `ecoflex15`, `ecoflex30`) VALUES 
                                                                (null,'$remesa','$S','$F','$E','$ecoflex6','$ecoflex15','$ecoflex30')";
            $result2 = $mysqli->query($insert_calculo);

            if (!$result || !$result2) {
                echo 400;
            } else {
                echo 200;
            }
        // } else {
        //     echo 300;
        // }
    // } else {
    //     $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='cerrado', `fecha_cierre`='$fecha_actual', 
    //             `observacion_cierre`='$obs_ruta', `importe`='$valor_declarado_cierre_pedido', `valor_declarado` = '$locacion_valor_declarado', reser3='0' WHERE `id_cons`='$id_pedido'";
    //     $result = $mysqli->query($sql);

    //     $datos_calculos = consul_cont_cajas($mysqli, $id_pedido);

    //     $S = $datos_calculos[0]['S'];
    //     $F = $datos_calculos[0]['F'];
    //     $E = $datos_calculos[0]['E'];
    //     $ecoflex6 = $datos_calculos[0]['ecoflex6'];
    //     $ecoflex15 = $datos_calculos[0]['ecoflex15'];
    //     $ecoflex30 = $datos_calculos[0]['ecoflex30'];

    //     $sql = "SELECT id_cons FROM bultos_rutas_agencias_pedidos_cab WHERE `agencia` = '$cambio_agencia' AND `ruta` = '$ruta_pedido' AND estado = '1'";
    //     $query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
    //     $datos = mysqli_fetch_array($query);
    //     $id_cons_cap = $datos['id_cons'];

    //     $insert_agencia_ruta_lin = "INSERT INTO `bultos_rutas_agencias_pedidos_lin`(`id_cons`, `ruta`, `pedido`, `remesa`, `estado`, `fecha_insert`, `fecha_proceso`) VALUES 
    //                                                                                    (null,'$id_cons_cap','$pedido','$remesa','0','$fecha_actual','$fecha_actual')";
    //     $mysqli->query($insert_agencia_ruta_lin);

    //     $insert_calculo = "INSERT INTO `bultos_calcu_cajas`(`id_cons`, `remesa`, `s`, `f`, `e`, `ecoflex6`, `ecoflex15`, `ecoflex30`) VALUES 
    //                                                             (null,'$remesa','$S','$F','$E','$ecoflex6','$ecoflex15','$ecoflex30')";
    //     $result2 = $mysqli->query($insert_calculo);

    //     if (!$result || !$result2) {
    //         echo 400;
    //     } else {
    //         echo 200;
    //     }
    // }
}

if ($metodo == 'DELETE') {
}
