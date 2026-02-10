<?php
include('../../config/database.php');
$url='http://129.146.161.23/BackEnd_Orion/lista_divisiones.php?lista';
$datos=$datos=file_get_contents($url);
$divisiones=json_decode($datos);
foreach($divisiones as $division) {
	$coddiv=$division->coddiv;
	$desdiv=$division->desdiv;
	$nif=$division->nif;
	$direccion=$division->direccion;
	$query=mysqli_query($mysqli,"SELECT * FROM `divisiones_ip6` WHERE coddiv='$coddiv'") or die('error en consulta'.mysqli_error($mysqli));
	$num=mysqli_num_rows($query);
	if ($num==0){
    echo $division->coddiv.'<br>';
		$insert=mysqli_query($mysqli,"INSERT INTO `divisiones_ip6` VALUES ('$coddiv','$desdiv','$nif','$direccion',NULL)") or die('error en registro'.mysqli_error($mysqli));
	}


}