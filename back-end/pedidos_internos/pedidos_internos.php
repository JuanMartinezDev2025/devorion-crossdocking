<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

if ($metodo == 'GET') {

    if(isset($_GET['codigo_pedido'])){
        
        $pedido = $_GET['codigo_pedido'];
        
        $sql="SELECT * FROM pedidos_int WHERE pedido = '$pedido'";
        $result = $mysqli->query($sql);
        $resultarray = array();
        
        foreach($result as $key){
            $resultarray[] = $key;
        }
        
        echo $codcli = $resultarray[0]['CODCLI'];
        
        if(strlen($codcli)==2){
            $url = "http://129.146.161.23/cosmetika/solicitudtraslado_r.php?pedido=".$pedido;
            $datos = file_get_contents($url);
            $datos_int = json_decode($datos, true);
            foreach ($datos_int as $int) {
                $estado_int = $int['estado'];
                $msg_int = str_replace("'","",$int['msg']);
            }
        }else{
            $url = "http://129.146.161.23/cosmetika/entregaVentas.php?pedido=".$pedido;
            $datos = file_get_contents($url);
            $datos_int = json_decode($datos, true);
            foreach ($datos_int as $int) {
                $estado_int = $int['estado'];
                $msg_int = str_replace("'","",$int['msg']);
            }
        }
        
        $update = "UPDATE pedidos_int SET ESTADO_INT = '$estado_int', RESPONSE = '$msg_int' WHERE pedido = '$pedido'";
        $mysqli->query($update);
    }
    
    if (isset($_GET['pedidos_internos'])) {
        $sql="SELECT * FROM pedidos_int";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i=0;
        foreach($result as $key){

            $pedido = $key['PEDIDO'];

            if($key['ESTADO_INT']==1){
                $boton_estado= "<a><span class='badge badge-success' style='font-size: 10px;'>Correcto</span></a>";
            }else{
                $boton_estado= "<a href='#' onclick='actualizar(`$pedido`)'><span class='badge badge-danger' style='font-size: 10px;'>Error</span>";
            }
            
            $resultarray[$i]['ID_CONS'] = $key['ID_CONS'];
            $resultarray[$i]['PEDIDO'] = $key['PEDIDO'];
            $resultarray[$i]['ANO'] = $key['ANO'];
            $resultarray[$i]['CODCLI'] = $key['CODCLI'];
            $resultarray[$i]['DESCLI'] = $key['DESCLI'];
            $resultarray[$i]['DIRECCION'] = $key['DIRECCION'];
            $resultarray[$i]['FECCAP'] = $key['FECCAP'];
            $resultarray[$i]['STATUS'] = $key['STATUS'];
            $resultarray[$i]['RESPONSE'] = $key['RESPONSE'];
            $resultarray[$i]['FECHA_PROCESO'] = $key['FECHA_PROCESO'];
            $resultarray[$i]['ESTADO_INT'] = $key['ESTADO_INT'];
            $resultarray[$i]['boton_estado'] = $boton_estado;
            $resultarray[$i]['boton_cliente'] = $boton_cliente;
            $i++;
        }

        echo json_encode($resultarray);
    }

}

if ($metodo == 'POST') {

}

if ($metodo == 'PUT') {

}

if ($metodo == 'DELETE') {

}