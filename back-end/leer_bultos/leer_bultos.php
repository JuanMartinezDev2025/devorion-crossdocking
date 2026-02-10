<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

function registros_usuario_by_bulto($mysqli, $user, $cod_bulto){

    $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$cod_bulto";
    $data_pedidos = file_get_contents($url);
    $pedidos = json_decode($data_pedidos,true);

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

function consul_pedido_by_id($mysqli, $id_pedido){
    
    $sql = "SELECT * FROM bultos_pedido_cab WHERE id_cons = '$id_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray[0]['cod_pedido'];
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

        $sql = "SELECT * FROM bultos_pedido_cab WHERE confirmacion_pedido = 'N'";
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
}

if ($metodo == 'POST') {
    if ($_POST['bultocode']) {

        $bultocode = $_POST['bultocode'];
        $url ="http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$bultocode";
        $data_pedidos = file_get_contents($url);
        $pedidos = json_decode($data_pedidos,true);

        //consulta
        $cod_pedido = $pedidos[0]['pedido'];
        $cod_bulto = $pedidos[0]['bulto'];
        $num_bulto = $pedidos[0]['nro_bulto'];
        $total_bulto = $pedidos[0]['total_bultos'];
        $cod_remesa = $pedidos[0]['remesa'];
        $cod_cliente = $pedidos[0]['cliente'];
        $agencia = $pedidos[0]['agencia'];

        $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `cod_bulto`, `num_bulto`) 
                                            VALUES (null,'$cod_pedido','$cod_bulto','$num_bulto')";
        $result = $mysqli->query($sql);

        $cant_cajas = consul_cant_bultos_by_pedido($mysqli, $cod_pedido);

        $veri_pedido_bulto = veri_pedido_bulto($mysqli, $cod_pedido);
        if (!empty($veri_pedido_bulto)) {

            $sql1 = "UPDATE `bultos_pedido_cab` SET `cajas_fisica`='$cant_cajas' WHERE `cod_pedido`='$cod_pedido'";

            $result2 = $mysqli->query($sql1);
        } else {
            $sql1 = "INSERT INTO `bultos_pedido_cab`(`id_cons`, `cod_pedido`, `remesa`, `cliente`, `agencia`, `cajas_sistema`, `cajas_fisica`,`confirmacion_pedido`) 
                                            VALUES (null,'$cod_pedido','$cod_remesa','$cod_cliente','$agencia','$total_bulto','1','N')";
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

if ($metodo == 'PUT') {

    $data = file_get_contents("php://input");
    $decodedData = json_decode($data, true);

    $id_pedido = $decodedData['id_pedido'];
    $observacion = $decodedData['observacion'];

    $cod_pedido = consul_pedido_by_id($mysqli, $id_pedido);
    $sql1 = "INSERT INTO `registro_bulto_pedido`(`id_cons`, `cod_pedido`, `cod_bulto`, `username`, `fecha_hora`) 
                                        VALUES (null,'$cod_pedido','','$username',CURRENT_TIMESTAMP)";
    $mysqli->query($sql1);
    
    $sql = "UPDATE `bultos_pedido_cab` SET `confirmacion_pedido`='Y', `observacion_cierre`='$observacion' WHERE `id_cons`='$id_pedido'";
    $result = $mysqli->query($sql);

    if (!$result) {
        echo 400;
    } else {
        echo 200;
    }

}

if ($metodo == 'DELETE') {
}