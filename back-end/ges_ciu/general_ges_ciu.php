<?php

include('../../config/database.php');
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':

        $sql = "SELECT * FROM provincias";
        $result = $mysqli->query($sql);
        $resultarray = array();
        foreach ($result as $key) {
            $resultarray[] = $key;
        }

        echo json_encode($resultarray);

        break;

    case 'POST':

        $dato_real = $_POST['dato_real'];
        $dato_cliente  =$_POST['dato_cliente'];
        $dia = $_POST['dia'];
        $url = 'http://129.146.161.23/BackEnd_Orion/pedidos.php?poblacion_a='.base64_encode($dato_real).'&poblacion_n='.base64_encode($dato_cliente);
        $info = file_get_contents($url);
        $sql="INSERT INTO `provincias`(`id_prov`, `dato_real`, `dato_cliente`, `dia`, `Reserva1`, `Reserva2`) VALUES 
                                      (null,'$dato_real','$dato_cliente','$dia','','')";
        $result = $mysqli->query($sql);

        if(!$result){
            echo 400;
        }else{
            echo 200;
        }

        break;

    case 'PUT':
        break;

    case 'DELETE':
        break;
}
