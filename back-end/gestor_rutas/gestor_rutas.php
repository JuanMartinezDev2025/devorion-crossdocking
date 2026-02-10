<?php
 ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
$bodega = $_SESSION['bodega'];

if ($metodo == 'GET') {
    if (isset($_GET['consul_pedidos_rutas'])) {
        $sql = "SELECT * FROM bultos_rutas_agencias_pedidos_cab";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);
    }

    if (isset($_GET['consul_pedido_rutas_agencias'])) {

        $ruta = $_GET['ruta'];
        $agencia = $_GET['agencia'];
        $fecha = date('Y-m-d').' 00:00:00';

        $query = mysqli_query($mysqli, "SELECT * FROM bultos_rutas_agencias_pedidos_cab WHERE id_cons='$agencia'") or die('Error en la consulta'. mysqli_error($mysqli));
        $row = mysqli_fetch_array($query);
        $estado_cab = $row['estado'];

        if ($estado_cab == '0') {
             $sql = "SELECT * FROM bultos_rutas_agencias_pedidos_lin bal WHERE bal.ruta = '$ruta' AND fecha_proceso >= '$fecha' and estado='0'";
            $result = $mysqli->query($sql);
            $resultarray = array();

            $i = 0;
            foreach ($result as $key) {

                $id_cons = $key['id_cons'];
                $btn = "<button class='btn btn-danger btn-md' onclick='limpiar_pedido_ruta($id_cons)'>X</button>";

                $resultarray[$i]['pedido'] = $key['pedido'];
                $resultarray[$i]['remesa'] = $key['remesa'];
                $resultarray[$i]['ruta'] = $key['ruta'];
                $resultarray[$i]['fecha_insert'] = $key['fecha_insert'];
                $resultarray[$i]['estado'] = $key['estado'];

                if ($key['estado'] == '0' || $key['estado'] == '1') {
                    $resultarray[$i]['btn_limpiar'] = $btn;
                }
                $update = "UPDATE bultos_rutas_agencias_pedidos_lin SET estado='1', id_ruta_cab='$agencia' WHERE id_cons='$id_cons'";
                $result_update = $mysqli->query($update);
                $query_u = mysqli_query($mysqli, "UPDATE bultos_rutas_agencias_pedidos_cab SET estado='1' WHERE id_cons='$agencia'") or die('Error en la consulta'. mysqli_error($mysqli));
                $i++;
            }

            echo json_encode($resultarray);
        }
        if ($estado_cab == '1' || $estado_cab == '2') {
            $sql = "SELECT * FROM bultos_rutas_agencias_pedidos_lin bal WHERE id_ruta_cab='$agencia'";
            $result = $mysqli->query($sql);
            $resultarray = array();

            $i = 0;
            foreach ($result as $key) {

                $id_cons = $key['id_cons'];
               
                if ($key['estado'] == '0' || $key['estado'] == '1') {
                     $btn = "<button class='btn btn-danger btn-md' onclick='limpiar_pedido_ruta($id_cons)'>X</button>";
                }else{$btn = "";}
                $resultarray[$i]['pedido'] = $key['pedido'];
                $resultarray[$i]['remesa'] = $key['remesa'];
                $resultarray[$i]['ruta'] = $key['ruta'];
                $resultarray[$i]['fecha_insert'] = $key['fecha_insert'];
                $resultarray[$i]['estado'] = $key['estado'];
                $resultarray[$i]['btn_limpiar'] = $btn;
                
                $i++;
            }

            echo json_encode($resultarray);
        }
        
    }

    if (isset($_GET['lista_vehiculos'])) {
        $url = "https://logitrack.systemsolutions.com.co/back-end/endpoint_orion.php?lista_user";
        echo $datos = file_get_contents($url);
    }
}

if ($metodo == 'POST') {

    if (isset($_POST['limpiar_pedido_ruta'])) {
        $id_cons = $_POST['id_cons'];

        $sql = "UPDATE `bultos_rutas_agencias_pedidos_lin` SET estado='0', id_ruta_cab=0 WHERE `id_cons` = '$id_cons'";
        $result = $mysqli->query($sql);

        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }

    if (isset($_POST['cambiar_ruta'])) {

        $id_ruta = $_POST['id_ruta'];

        $update = "UPDATE `bultos_rutas_agencias_pedidos_cab` SET `estado` = '2' WHERE `id_cons` = '$id_ruta' and estado='1'";
        $result = $mysqli->query($update);

        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }

    if (isset($_POST['crear_ruta'])) {
        $crear_ruta = $_POST['crear_ruta'];
        $ruta_pedido = $_POST['ruta_pedido'];
        $vehiculo_ruta = $_POST['vehiculo_ruta'];
        $agencia_ruta = $_POST['agencia_ruta'];
        $num_sello_ruta = $_POST['num_sello_ruta'];
        $fecha_servicio_ruta = $_POST['fecha_servicio_ruta'];

        $usuario_vehiculo = $_POST['usuario_vehiculo'];
        $nombre_vehiculo = $_POST['nombre_vehiculo'];

        $codigo_proceso = uniqid();

        $insert = "INSERT INTO `bultos_rutas_agencias_pedidos_cab`(`id_cons`, `ruta`, `vehiculo`, `agencia`, `num_sello`, `fecha_servicio`,
                                                                  `fecha_asignacion`, `estado`, `bodega`, `usuario_reg`, `reser1`, `reser2`, `reser3`) 
                                                          VALUES (null,'$ruta_pedido','$vehiculo_ruta','$agencia_ruta','$num_sello_ruta','$fecha_servicio_ruta',
                                                                  CURRENT_TIMESTAMP,'0','$bodega','$username','$usuario_vehiculo','$nombre_vehiculo','')";
        $result = $mysqli->query($insert);

        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }

    if (isset($_POST['limpiar_lista_pedidos'])) {
        $id_pedidos_ruta = $_POST['id_pedidos_ruta'];

        $sql = "SELECT * FROM bultos_rutas_agencias_pedidos_cab WHERE id_cons = '$id_pedidos_ruta' AND estado = '0'";
        $datos = mysqli_query($mysqli, $sql) or die('Error en consulta' . mysqli_error($mysqli));
        $data_array  = mysqli_fetch_assoc($datos);

        if (!empty($data_array)) {
            echo 300;
        } else {
            $update = "UPDATE `bultos_rutas_agencias_pedidos_lin` SET `estado`='1' WHERE `ruta`='$id_pedidos_ruta' AND `estado`='0'";

            $result = $mysqli->query($update);

            if (!$result) {
                echo 400;
            } else {
                echo 200;
            }
        }
    }
}
