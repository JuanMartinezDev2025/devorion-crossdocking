<?php
include("../../config/database.php");
$metodo = $_SERVER['REQUEST_METHOD'];
//error_reporting(0);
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
        $query = mysqli_query($mysqli, "SELECT bpc.agencia agencia, bpc.remesa guia FROM bultos_pedido_cab bpc WHERE bpc.agencia IN('OPENCELTA','OPENPHAREX','OPENLOG') AND NOT EXISTS (SELECT 1 FROM soportes_solistica ss WHERE ss.remesa=bpc.remesa) AND bpc.id_cons > (SELECT bpca.id_cons FROM bultos_pedido_cab bpca WHERE bpca.remesa=(select remesa from soportes_solistica order by id desc limit 1)) LIMIT 25") or die('Error en la consulta' . mysqli_error($mysqli));
        $data = mysqli_fetch_all($query);
        foreach ($data as $row) {
            //echo $row[1] . "<br>";
            $g = $row[1];
            $url1 = "http://141.148.135.189/soportes/soporte_solistica.php?remesa=".$g;
            $resp = @file_get_contents($url1);
            if($resp == 'S'){
                echo $g.'<br>';
                $query = mysqli_query($mysqli, "INSERT INTO `soportes_solistica` (`id`, `remesa`, `ruta`, `fecha_proceso`) VALUES (NULL, '$g', '', CURRENT_TIMESTAMP);");
                if (!$query) {
                    die('Error en el registro' . mysqli_error($mysqli));
                }
            }
        }
        exit();
        while ($row = mysqli_fetch_array($query)) {
            $g = $row['guia'];
            $url1 = "http://141.148.135.189/soportes/soporte_solistica.php?remesa=".$g;
            $resp = @file_get_contents($url1);
            if($resp == 'S'){
                echo $g.'<br>';
                $query = mysqli_query($mysqli, "INSERT INTO `soportes_solistica` (`id`, `remesa`, `ruta`, `fecha_proceso`) VALUES (NULL, '$g', '', CURRENT_TIMESTAMP);");
                if (!$query) {
                    die('Error en el registro' . mysqli_error($mysqli));
                }
            }
        }
    }

}
