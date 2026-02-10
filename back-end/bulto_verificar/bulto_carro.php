<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
$fecha_proceso = date("Y-m-d H:i:s");
$user = '';
if ($metodo == 'GET') {
    if (isset($_GET['bulto'])) {
        $b = $_GET['bulto'];
        $cr = $_GET['codrecurso'];
        $query = mysqli_query($mysqli, "SELECT DISTINCT codbulto FROM `bultos_carro_picking` WHERE codrecurso = '$cr' AND cargado='N'") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if($num >= 12){echo "4"; exit();}
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_carro_picking WHERE codbulto='$b' AND cargado='N'") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if($num > 0){echo "1"; exit();}
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_carro_picking WHERE codbulto='$b' AND cargado='S'") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if($num > 0){echo "3"; exit();}
        $query_p = mysqli_query($mysqli, "SELECT * FROM parametros_carrop WHERE codrecurso='$cr'") or die('Error en la consulta' . mysqli_error($mysqli));
        $rowp = mysqli_fetch_array($query_p); $pais = $rowp['pais'];
        if($pais == 'COL'){
            $url_bulto = 'http://129.146.161.23/BackEnd_Orion/carro_picking.php?bulto='.$b.'&rc='.$cr;
        }else{
            $url_bulto = 'http://129.146.161.23/BackEnd_Orion/carro_picking_rd.php?bulto='.$b.'&rc='.$cr;
        }
        $data_lineas = file_get_contents($url_bulto);
        if($data_lineas == '0'){echo "2"; exit();}
        $lin_bulto = json_decode($data_lineas, true);
        
        foreach ($lin_bulto as $lin) {
            $ubi = $lin['ubicacion'];
            $ean = $lin['ean'];
            $desart = $lin['desart'];
            $codped = $lin['codped'];
            $cant = $lin['cantidad'];
            $codlot = $lin['codlot'];
            $codmov = $lin['codmov'];
            $codbulto = $lin['codbulto'];
            $serieexp = $lin['serieexp'];
            $ordsal = $lin['ordensalida'];
            $codart = $lin['codart'];
            
            $query = mysqli_query($mysqli, "INSERT INTO bultos_carro_picking VALUES 
            (NULL,'$codbulto','$codped','$codmov','$ubi','$codart','$ean','$desart','$codlot','$cant','$serieexp','$ordsal',0,'$cr',0,'$fecha_proceso','N','N','','')");
            if (!$query) { die('Error en el registro' . mysqli_error($mysqli));}
        }
        echo "0";
        
    }

    if (isset($_GET['cod_recurso'])) {
        $rc = $_GET['cod_recurso'];
        $query = mysqli_query($mysqli, "SELECT codbulto, codped, serieexp, COUNT(codmov) cantmov FROM bultos_carro_picking WHERE codrecurso='$rc' AND cargado='N' GROUP BY codbulto, codped, serieexp ORDER BY fecha_proceso") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array(); $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $json[] = array(
                'seq' => $seq,
                'bulto' => $row['codbulto'],
                'pedido' => $row['codped'],
                'serie' => $row['serieexp'],
                'nromov' => $row['cantmov']
            );
            $seq++;
        }
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }

    if (isset($_GET['cod_recurso_carga'])) {
        $cr = $_GET['cod_recurso_carga'];
        $query = mysqli_query($mysqli, "SELECT id_picking, ubicacion, ean, desart, codped, SUM(cantidad) cantidad, codlot, codmov, codbulto, codrecurso, serieexp FROM bultos_carro_picking WHERE codrecurso='$cr' AND cargado='N' GROUP BY codmov, ubicacion, ubicacion ORDER BY ordensalida") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array(); $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $id = $row['id_picking'];
            $update = mysqli_query($mysqli, "UPDATE bultos_carro_picking SET cargado='S' WHERE id_picking=$id") or die('Error en la consulta' . mysqli_error($mysqli));
            $json[] = array(
                'seq' => $seq,
                'ubicacion' => $row['ubicacion'],
                'ean' => $row['ean'],
                'desart' => $row['desart'],
                'codped' => $row['codped'],
                'cantidad' => $row['cantidad'],
                'codlot' => $row['codlot'],
                'codmov' => $row['codmov'],
                'codbulto' => $row['codbulto'],
                'codrecurso' => $row['codrecurso'],
                'serieexp' => $row['serieexp'],
                'id_picking' => $row['id_picking']
            );
            $seq++;
        }
        $update = mysqli_query($mysqli, "UPDATE parametros_carrop SET estado='1' WHERE codrecurso='$cr'") or die('Error en la consulta' . mysqli_error($mysqli));
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }
    
    if (isset($_GET['s_codrecurso'])) {
        $rc = $_GET['s_codrecurso'];
        $query = mysqli_query($mysqli, "SELECT * FROM parametros_carrop WHERE codrecurso='$rc'") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array(); $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $json[] = array(
                'url1' => $row['url_in'],
                'url2' => $row['url_out'],
                'estado' => $row['estado']
            );
        }
        $jsonstring = json_encode($json[0]);
        echo $jsonstring;
    }
    
    if (isset($_GET['cr'])) {
        $cr = $_GET['cr']; $u = $_GET['u']; $e = $_GET['e']; $p = $_GET['p']; $b = $_GET['b']; $c = $_GET['c']; $l = $_GET['l'];
        $update = mysqli_query($mysqli, "UPDATE bultos_carro_picking SET cargado='R', cantidadreal='$c', diferencia= (cantidad-$c)
        WHERE ubicacion='$u' AND ean='$e' AND codped='$p' AND codbulto='$b' AND codlot='$l' AND cargado='S' AND cantidadreal=0 AND integrado='N' AND codrecurso='$cr'") or die('Error en la consulta' . mysqli_error($mysqli));
        
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_carro_picking WHERE cargado='S' AND codrecurso='$cr'") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if ($num == 0) {
            $update = mysqli_query($mysqli, "UPDATE parametros_carrop SET estado='0' WHERE codrecurso='$cr'") or die('Error en la consulta' . mysqli_error($mysqli));
        }
        echo "correcto";
    }
}

if ($metodo == 'POST') {
    if (isset($_POST['bulto'])) {
        $b = $_POST['bulto'];
        $e = $_POST['ean'];
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean LIKE '%$e%' AND cantverificada<cantservida") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if ($num == 0) {
            echo "0";
            $texto_error = 'el ean no esta relacionado a ningun articulo del bulto o la linea ya esta completa.';
            $sql="INSERT INTO `reporte_bultos_verifica`(`id_cons`, `usuario`, `bulto`, `error`, `fecha`) VALUES 
                                                            (NULL,'$user','$b','$texto_error',CURRENT_TIMESTAMP)";
            $query = mysqli_query($mysqli, $sql);
        } elseif ($num == 1) {
            $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET cantverificada=(cantverificada+1), seqlin='1' WHERE codbulto='$b' AND ean LIKE '%$e%' AND cantverificada<cantservida") or die('Error en la consulta' . mysqli_error($mysqli));
            $query_r = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean NOT LIKE '%$e%' order by seqlin") or die('Error en la consulta' . mysqli_error($mysqli));
            $s = 2;
            while ($row_r = mysqli_fetch_array($query_r)) {
                $id = $row_r['id_ver'];
                $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET seqlin='$s' WHERE id_ver='$id'") or die('Error en la consulta' . mysqli_error($mysqli));
                $s++;
            }
            echo "1";
        } elseif ($num > 1) {
            $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean LIKE '%$e%' AND cantverificada<cantservida and cantverificada > 0") or die('Error en la consulta' . mysqli_error($mysqli));
            $num = mysqli_num_rows($query);
            if ($num == 0) {
                $query2 = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean LIKE '%$e%' AND cantverificada<cantservida LIMIT 1") or die('Error en la consulta' . mysqli_error($mysqli));
                $row = mysqli_fetch_array($query2);
                $id = $row['id_ver'];
                $lote = $row['lote'];
                $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET cantverificada=(cantverificada+1), seqlin='1' WHERE id_ver='$id'") or die('Error en la consulta' . mysqli_error($mysqli));
                $query_r = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND id_ver !=$id") or die('Error en la consulta' . mysqli_error($mysqli));
                $s = 2;
                while ($row_r = mysqli_fetch_array($query_r)) {
                    $id = $row_r['id_ver'];
                    $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET seqlin='$s' WHERE id_ver='$id'") or die('Error en la consulta' . mysqli_error($mysqli));
                    $s++;
                }
                echo 'L' . $lote;
            } else {
                $query3 = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean LIKE '%$e%' AND cantverificada<cantservida and cantverificada > 0 LIMIT 1") or die('Error en la consulta' . mysqli_error($mysqli));
                $row = mysqli_fetch_array($query3);
                $id = $row['id_ver'];
                $lote = $row['lote'];
                $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET cantverificada=(cantverificada+1), seqlin='1' WHERE id_ver='$id'") or die('Error en la consulta' . mysqli_error($mysqli));
                $query_r = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND id_ver !=$id") or die('Error en la consulta' . mysqli_error($mysqli));
                $s = 2;
                while ($row_r = mysqli_fetch_array($query_r)) {
                    $id = $row_r['id_ver'];
                    $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET seqlin='$s' WHERE id_ver='$id'") or die('Error en la consulta' . mysqli_error($mysqli));
                    $s++;
                }
                echo "1";
            }
        }
    }
}
