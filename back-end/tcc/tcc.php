<?php
include("../../config/database.php");
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    if (isset($_GET['lista'])) {
        $query = mysqli_query($mysqli, "SELECT DISTINCT guia FROM tmp_tcc WHERE estado=''") or die('Error en la consulta' . mysqli_error($mysqli));
        
        while ($row = mysqli_fetch_array($query)) {
            $g = $row['guia'];
            echo $g.'<br>';
            $url1 = "http://129.146.161.23/BackEnd_Orion/tcc/ws_consulta_traza.php?remesa=$g";
            $resp = file_get_contents($url1);
            if($resp == 'S'){
                $query = mysqli_query($mysqli, "UPDATE tmp_tcc SET estado='S' WHERE guia=$g");
                if (!$query) {
                    die('Error en el registro' . mysqli_error($mysqli));
                }
            }
        }
    }
    
    if (isset($_GET['soportes'])) {
        $query = mysqli_query($mysqli, "SELECT DISTINCT guia FROM tmp_tcc WHERE subestado='' AND estado='S'") or die('Error en la consulta' . mysqli_error($mysqli));
        
        while ($row = mysqli_fetch_array($query)) {
            $g = $row['guia'];
            echo $g.'<br>';
            $url1 = "http://141.148.135.189/soportes/soporte_tcc.php?remesa=".$g;
            $resp = file_get_contents($url1);
            if($resp == 'S'){
                $query = mysqli_query($mysqli, "UPDATE tmp_tcc SET subestado='S' WHERE guia=$g");
                if (!$query) {
                    die('Error en el registro' . mysqli_error($mysqli));
                }
            }
        }
    }

}
