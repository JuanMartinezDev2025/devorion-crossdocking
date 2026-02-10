<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
$fecha_proceso = date("Y-m-d H:i:s");
$user = '';
if ($metodo == 'GET') {
    if (isset($_GET['listado'])) {
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_carro_picking WHERE cargado='R' AND integrado='N'") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array(); $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $id = $row['id_picking'];
            $cm = $row['codmov'];
            $url_bulto = 'http://129.146.161.23/BackEnd_Orion/carro_picking.php?confirmar&codmov='.$cm;
            $data_lineas = file_get_contents($url_bulto);
            $update = mysqli_query($mysqli, "UPDATE bultos_carro_picking SET integrado='S' WHERE id_picking=$id") or die('Error en la consulta' . mysqli_error($mysqli));
            
        }
    }
}

if ($metodo == 'POST') {
    
}
