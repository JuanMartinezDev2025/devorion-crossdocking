<?php 

$file = 'back-end/Archivos/PEDIDODEMO2.xls';
$fp = fopen($file, 'r');

$cid = ftp_connect("129.146.151.214");
// Luego creamos un login al mismo con nuestro usuario y contrase帽a
$resultado = ftp_login($cid, "orion", "root123");

if(!$fp){
    echo "el archivo no abre";
}

if ((!$cid) || (!$resultado)) {
    echo "Fallo en la conexi贸n";
    die;
} else {

    ftp_fput($cid, 'PEDIDODEMO2.xls', $fp, FTP_ASCII);
    echo 'Excel cargado satisfactoriamente';
}

?>