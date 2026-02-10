<?php
date_default_timezone_set('America/Bogota');
include('config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];

if($metodo=='GET'){
   
   if(isset($_GET['dato'])){
       $d = mysqli_real_escape_string($mysqli,$_GET['dato']);
       $mysqli->set_charset("utf8");
       $sql = "SELECT * FROM `provincias` WHERE dato_real='$d'";
       $query = mysqli_query($mysqli, $sql) or die('Error en la consulta'. mysqli_error($mysqli));
        $num= mysqli_num_rows($query);
        if($num==0){echo "0";}
        else{
            $row = mysqli_fetch_array($query);
            $rst = $row['dato_cliente'];
            echo $rst;
        }
   }

        
}

if($metodo=='POST'){
    
}