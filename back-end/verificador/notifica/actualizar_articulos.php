<?php
include '../../config/database.php';
$url='http://129.146.161.23/BackEnd_Orion/lista_articulos.php?lista';
$datos=file_get_contents($url);
$articulos=json_decode($datos);
foreach($articulos as $articulo) {
	$codart=$articulo->codart;
	$coddiv=$articulo->coddiv;
	$codartdiv=$articulo->codartdiv;
	$desart=$articulo->desart;
	$uniemb=$articulo->uniemb;
	$tipoembadef=$articulo->tipoembadef;
	$unidades=$articulo->unidades;
	$unidadeshost=$articulo->unidadeshost;
	$query=mysqli_query($mysqli,"SELECT * FROM `articulos_ip6` WHERE codart='$codart'") or die('error en consulta'.mysqli_error($mysqli));
	$num=mysqli_num_rows($query);
	if ($num==0){
    echo $articulo->codart.'<br>';
		$insert=mysqli_query($mysqli,"INSERT INTO `articulos_ip6` VALUES (NULL,'$codart','$coddiv','$codartdiv','$desart','$uniemb','$tipoembadef','$unidades','$unidadeshost')") or die('error en registro'.mysqli_error($mysqli));
	}
}


