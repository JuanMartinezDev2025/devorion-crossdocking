<?php
date_default_timezone_set('America/Bogota');
include('../config/database.php');

$url_pedidos = 'http://129.146.151.238/orion/leer_pedidos.php';
$data_pedidos = file_get_contents($url_pedidos);
$pedidos = json_decode($data_pedidos,true);

foreach ($pedidos as $pedido){
    $codped = $pedido['codigo_pedido'];
    $div = $pedido['codigo_division'];
    $codage = $pedido['agencia'];
    $divage = $pedido['codigo_cliente_sol'];
    $remesa = $pedido['remesa'];
    $valor_d = $pedido['valor_declarado'];
    $obs = $pedido['observaciones'];
    $oc = $pedido['orden_compra'];
    $codcli = $pedido['codigo_cliente'];
    $descli = $pedido['nombre_cliente'];
    $direccion = $pedido['direccion_cliente'];
    $poblacion = $pedido['ciudad_cliente'];    
    $dane = $pedido['codigo_dane'];
    $tel = $pedido['telefono_cliente'];
    $cajas_seca = $pedido['cajas_secas'];
    $cajas_fria = $pedido['cajas_neveras'];
    $peso_seco = $pedido['kilos_secas'];
    $peso_frio = $pedido['kilos_neveras'];
    $serie_exp = $pedido['serie_exp'];
    $bodega = $pedido['bodega'];
    $fec_pedido = $pedido['fecha_pedido'];
    $fec_servicio = $pedido['fecha_cita'];    
    $fec_carga = date("Y-m-d H:i:s");
    $query = mysqli_query($mysqli, "SELECT * FROM lista_pedidos WHERE codigo_pedido='$codped' AND codigo_cliente='$codcli'");
    $num = mysqli_num_rows($query);
    if($num == 0){
        $insert = mysqli_query($mysqli, "INSERT INTO lista_pedidos VALUES(NULL,
            '$codped','$div','$codage','$remesa','$codcli','$descli','$direccion','$poblacion','$dane','$tel','$oc','$valor_d','$bodega','$serie_exp','$fec_pedido','$fec_servicio','$cajas_fria','$peso_frio','$cajas_seca','$peso_seco','$obs','$divage','','',0,0)") or die('Error en el registro'. mysqli_error($mysqli));
            echo "insert ->".$codped."<br>";
    }
}