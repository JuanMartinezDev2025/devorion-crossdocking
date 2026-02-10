<?php
$filename = "Informe de Bultos.xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=" . $filename);

date_default_timezone_set('America/Bogota');
include('../../config/database.php');

$fecha_inicial = $_GET['fecha_inicial1'] . " 00:00:00";
$fecha_fin = $_GET['fecha_fin'] . " 23:59:59";

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];


function consul_bulto($cod_bulto)
{
    $url = "http://129.146.161.23/BackEnd_Orion/bultos.php?bulto=$cod_bulto";
    $data_pedidos = file_get_contents($url);
    // var_dump(json_decode($data_pedidos, true));
    return json_decode($data_pedidos, true);
}

function contar_errores($mysqli, $cod_bulto){
    $sql="SELECT COUNT(*) AS cont_error FROM reporte_bultos_verifica WHERE bulto = '$cod_bulto'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }
    return $resultarray[0]['cont_error'];
}


$sql = "SELECT codbulto, COUNT(*) nro_ref, SUM(cantverificada) cant_verf, usuario, fec_termina, fecha
            FROM bultos_verifica WHERE fecha BETWEEN '$fecha_inicial' AND '$fecha_fin' GROUP by codbulto";
$result = $mysqli->query($sql);
?>

<table border="1">
    <thead>
        <tr>
            <th>Codigo Bulto</th>
            <th>Nro Referencia</th>
            <th>Cantidad Verificada</th>
            <th>Usuario</th>
            <th>Fecha Terminacion</th>
            <th>Fecha de inicio - hora (cuando se lee el bulto)</th>
            <th>Sumatoria de errores</th>
            <th>Cliente</th>
            <th>Division</th>
            <th>Cantidad pedida</th>
        </tr>
    </thead>
    <tbody>
        <?php

        foreach ($result as $key) {
            $data_bulto = consul_bulto($key['codbulto']);
            $remesa = $data_bulto[0]['remesa'];

            
            ?>
            <tr>
                <td><?php echo $key['codbulto'];?></td>
                <td><?php echo $key['nro_ref'];?></td>
                <td><?php echo $key['cant_verf'];?></td>
                <td><?php echo $key['usuario'];?></td>
                <td><?php echo $key['fec_termina'];?></td>
                <td><?php echo $key['fecha'];?></td>
                <td><?php echo contar_errores($mysqli, $key['codbulto']); ?></td>
                <td><?php echo $data_bulto[0]['cliente']; ?></td>
                <td><?php echo $data_bulto[0]['division']; ?></td>
                <td><?php echo $data_bulto[0]['total_bultos']; ?></td>
            </tr>
        <?php }?>
        
    </tbody>
</table>