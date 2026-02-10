<?php 

$file = "PEDIDODEMO2-040923A.xls";
$fp = fopen($file, 'r');

$cid = ftp_connect("129.146.151.214");
// Luego creamos un login al mismo con nuestro usuario y contraseña
$resultado = ftp_login($cid, "orion", "root123");

if(!$fp){
    echo "el archivo no abre";
}

if ((!$cid) || (!$resultado)) {
    echo "Fallo en la conexión";
    die;
} else {
    ftp_put($cid, $file, $file, FTP_ASCII);
    echo 'Excel cargado satisfactoriamente';
}

?>