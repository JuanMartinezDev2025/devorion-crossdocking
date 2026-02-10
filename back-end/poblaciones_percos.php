<?php 

include('../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

if($metodo == 'GET'){
    if (isset($_GET['p'])) {
        $p = $_GET['p'];
        $query = mysqli_query($mysqli,"SELECT * FROM poblaciones_percos WHERE entrada='$p'") or die('Error en consulta'.mysqli_error($mysqli));
    	$rows  = mysqli_num_rows($query);
    	if ($rows > 0) {
    		$data  = mysqli_fetch_assoc($query);
    		$sal= $data['salida'];
    	}else{$sal=$p;}
    	$json[] = array(
            'salida' => $sal
        );
        $jsonstring = json_encode($json[0]);
        echo $jsonstring;
    }
}