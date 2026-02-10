<?php

date_default_timezone_set('America/Bogota');
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
session_start();
$fecha_proceso = date("Y-m-d H:i:s");
$user = $_SESSION['username'];

if ($metodo == 'GET') {
    if (isset($_GET['bulto'])) {
        $b = $_GET['bulto'];
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b'") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if($num >0){echo "1"; exit();}
        $url_bulto = 'http://129.146.151.238/bultos/verifica_bulto.php?bulto=' . $b;
        $data_lineas = file_get_contents($url_bulto);
        $lin_bulto = json_decode($data_lineas, true);
        
        var_dump($lin_bulto);
        exit('w');
        foreach ($lin_bulto as $lin) {
            $datos = $lin['datos'];
            if ($lin['status'] == 1) {
                foreach ($datos as $d) {
                    $s = $d['seq'];
                    $a = $d['codart'];
                    $da = $d['desart'];
                    $e = $d['ean'];
                    $l = $d['lote'];
                    $cp = $d['cantp'];
                    $cs = $d['cants'];
                    $bg = $d['bodega'];
                    $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND ean='$e' AND lote='$l' AND codart='$a'") or die('Error en la consulta' . mysqli_error($mysqli));
                    $num = mysqli_num_rows($query);
                    if ($num == 0) {
                        $query = mysqli_query($mysqli, "INSERT INTO bultos_verifica VALUES (NULL,'$b','$s','$a','$da','$e','$l','$cp','$cs',0,'$user','$fecha_proceso','','$bg')");
                        if (!$query) {
                            die('Error en el registro' . mysqli_error($mysqli));
                        }
                    }
                }
                echo "1";
            } else {
                echo "0";
                $texto_error = 'Estado diferente a 9000, por favor verifique el codigo.';
                $sql="INSERT INTO `reporte_bultos_verifica`(`id_cons`, `usuario`, `bulto`, `error`, `fecha`) VALUES 
                                                                (NULL,'$user','$b','$texto_error',CURRENT_TIMESTAMP)";
                $query = mysqli_query($mysqli, $sql);
            }
        }
        
    }

    if (isset($_GET['codbulto'])) {
        $b = $_GET['codbulto'];
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' order by seqlin") or die('Error en la consulta' . mysqli_error($mysqli));
        $color = '';
        $bg = '';
        $json = array();
        while ($row = mysqli_fetch_array($query)) {
            if ($row['cantverificada'] == 0) {
                $color = 'black';
                $bg = 'white';
            } else {
                if ($row['cantverificada'] == $row['cantservida']) {
                    $color = 'white';
                    $bg = 'green';
                } else {
                    $color = 'white';
                    $bg = 'red';
                }
            }
            $json[] = array(
                'seq' => $row['seqlin'],
                'codigo' => $row['codart'],
                'articulo' => $row['desart'],
                'ean' => $row['ean'],
                'lote' => $row['lote'],
                'cants' => $row['cantservida'],
                'cantv' => $row['cantverificada'],
                'color' => $color,
                'bg' => $bg
            );
        }
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }

    if (isset($_GET['bulto_conf'])) {
        $b = $_GET['bulto_conf'];
        $query = mysqli_query($mysqli, "SELECT * FROM bultos_verifica WHERE codbulto='$b' AND cantservida != cantverificada") or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if ($num == 0) {
            $update = mysqli_query($mysqli, "UPDATE bultos_verifica SET fec_termina='$fecha_proceso' WHERE codbulto='$b'") or die('Error en la consulta' . mysqli_error($mysqli));
            $url_bulto = 'http://129.146.151.238/bultos/verifica_bulto.php?bulto_f=' . $b;
            $data_lineas = file_get_contents($url_bulto);
            echo "1";
        } else {
            echo "0";
            $texto_error = 'hay lineas con diferencias, por favor validar';
            $sql="INSERT INTO `reporte_bultos_verifica`(`id_cons`, `usuario`, `bulto`, `error`, `fecha`) VALUES 
                                                            (NULL,'$user','$b','$texto_error',CURRENT_TIMESTAMP)";
            $query = mysqli_query($mysqli, $sql);
        }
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
