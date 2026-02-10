<?php
ini_set('display_errors', 1);
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];

//Registrar nuevo articulo
if($metodo=='POST'){

}

//Consultar todos
if($metodo=='GET'){

    if(isset($_GET['lista'])){
        $query = mysqli_query($mysqli, "SELECT DISTINCT NRO_DOCUMENTO_PEDIDO, FECHA_CITA, HORA_CITA FROM `xipveripedidos` WHERE ESTADO=2000 and FECHA_CITA !=''") or die('Error en la consulta'. mysqli_error($mysqli));
        $rows = mysqli_fetch_all($query,MYSQLI_ASSOC);
        $jsonstring = json_encode($rows);
        echo $jsonstring; 
    }
    if(isset($_GET['pedido'])){
        $cod = $_GET['pedido'];
        $query = mysqli_query($mysqli, "UPDATE xipveripedidos SET ESTADO=5000 WHERE NRO_DOCUMENTO_PEDIDO='$cod' and ESTADO=2000 and FECHA_CITA !=''") or die('Error en la actualizacion'. mysqli_error($mysqli));
    }
}
