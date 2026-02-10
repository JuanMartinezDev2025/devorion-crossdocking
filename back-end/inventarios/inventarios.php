<?php
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
include('funciones.php');
$metodo = $_SERVER['REQUEST_METHOD'];
session_start();
$fecha_proceso = date("Y-m-d H:i:s");

if ($metodo == 'GET') {
    if (isset($_GET['cod_inventario'])) {
        $cod_inventario = $_GET['cod_inventario'];

        $url = "http://129.146.161.23/BackEnd_Orion/leer_inventario.php?lista&codigo=$cod_inventario";
        $datos = file_get_contents($url);
        $datos_array = json_decode($datos, true);

        if ($datos_array[0]['status'] == '1') {
            $est = 1;
            $datos_int = $datos_array[0]['msg'];
            $alerta_color = 'success';
            $msg_f = "Inventario cargado";
            $query = mysqli_query($mysqli, "SELECT * FROM tomas_inventario WHERE codinve='$cod_inventario'") or die('Error en la consulta' . mysqli_error($mysqli));
            $num = mysqli_num_rows($query);
            if ($num > 0) {
                $array = array(
                    'alerta' => $alerta_color,
                    'msg' => $msg_f,
                    'status' => $est
                );
                echo json_encode($array);
                exit();
            }
            foreach ($datos_int as $lin) {
                $ci = $lin['codinve'];
                $li = $lin['codlininve'];
                $ca = $lin['codart'];
                $cl = $lin['codlot'];
                $cu = $lin['codubi'];
                $cm = $lin['codmat'];
                $ps = $lin['posstk'];
                $cn = $lin['cantidad'];
                $bl = $lin['bloqueos'];
                $te = $lin['tipoemba'];
                $ue = $lin['uniemb'];
                $ec = $lin['embcont'];
                $cr = $lin['codrecep'];
                $car = $lin['codarea'];
                $os = $lin['ordensalida'];
                $bo = $lin['bodega'];
                $opc = $lin['codopecrea'];
                $fec = $lin['feccreado'];
                $hc = $lin['horacreado'];
                $st = $lin['status'];
                $dart = $lin['desart'];
                $query = mysqli_query($mysqli, "INSERT INTO tomas_inventario VALUES (NULL,'$ci','$li','$ca','$dart','$cl','$cu','$cm','$ps','$li','$cn','$bl',
                '$te','$ue','$ec','$cr','$car','$os','$bo','$opc','$fec','$hc','$st','','','','','','','','','','','','','','','','')");
                if (!$query) {
                    die('Error en el registro' . mysqli_error($mysqli));
                }
            }
        } else {
            $est = 0;
            $msg = $datos_array[0]['msg'];
            $alerta_color = 'danger';
            $msg_f = "$msg";
        }

        $array = array(
            'alerta' => $alerta_color,
            'msg' => $msg_f,
            'status' => $est
        );

        echo json_encode($array);
    }

    if (isset($_GET['lin_inventario'])) {
        $cod = $_GET['lin_inventario'];
        $query = mysqli_query($mysqli, "SELECT * FROM tomas_inventario WHERE codinve='$cod' ORDER BY ordensalida") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array();
        $seq = 1;
        while ($row = mysqli_fetch_array($query)) {

            $id_toma = $row['id_toma'];
            $status = $row['status'];

            switch ($row['status']) {
                case '150':
                    $check = "";
                    $estado = "<span class='badge badge-primary'>En Toma 1</span>";
                    break;

                case '100':
                    $check = '<input type="checkbox" style="font-size: 10px; text-align: center;" value="' . $id_toma . '?' . $status . '">';
                    $estado = "<span class='badge badge-warning'>Pte Asigna T1</span>";
                    break;

                case '250':
                    $check = "";
                    $estado = "<span class='badge badge-primary'>En Toma 2</span>";
                    break;

                case '200':
                    $check = '<input type="checkbox" style="font-size: 10px; text-align: center;" value="' . $id_toma . '?' . $status . '">';
                    $estado = "<span class='badge badge-warning'>Pte Asigna T2</span>";
                    break;

                case '350':
                    $check = "";
                    $estado = "<span class='badge badge-primary'>En Toma 3</span>";
                    break;

                case '300':
                    $check = '<input type="checkbox" style="font-size: 10px; text-align: center;" value="' . $id_toma . '?' . $status . '">';
                    $estado = "<span class='badge badge-warning'>Pte Asigna T3</span>";
                    break;

                case '450':
                    $check = "";
                    $estado = "<span class='badge badge-primary'>En Toma 4</span>";
                    break;

                case '400':
                    $check = '<input type="checkbox" style="font-size: 10px; text-align: center;" value="' . $id_toma . '?' . $status . '">';
                    $estado = "<span class='badge badge-warning'>Pte Asigna T4</span>";
                    break;

                case '550':
                    $check = "";
                    $estado = "<span class='badge badge-primary'>En Toma 5</span>";
                    break;

                case '500':
                    $check = '<input type="checkbox" style="font-size: 10px; text-align: center;" value="' . $id_toma . '?' . $status . '">';
                    $estado = "<span class='badge badge-warning'>Pte Asigna T5</span>";
                    break;

                case '1000':
                    $check = '';
                    $estado = "<span class='badge badge-success'>Finalizado</span>";
                    break;
            }

            $json[] = array(
                'seq' => $seq,
                'codart' => $row['codart'],
                'desart' => $row['desart'],
                'codubi' => $row['codubi'],
                'codmat' => $row['codmat'],
                'codlot' => $row['codlot'],
                'cantidad' => $row['cantidad'],
                'codrecep' => $row['codrecep'],
                'status' => $estado,
                'base_status' => $row['status'],
                'bodega' => $row['bodega'],
                'id_toma' => $row['id_toma'],
                'check' => $check,
                'toma1' => $row['toma_01'],
                'toma2' => $row['toma_02'],
                'toma3' => $row['toma_03'],
                'toma4' => $row['toma_04'],
                'toma5' => $row['toma_05'],
            );
            $seq++;
        }
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }

    if (isset($_GET['cod_toma'])) {
        $username = $_SESSION['username'];
        $sql = "SELECT * FROM tomas_inventario 
                    WHERE (
                            user_realiza_01='$username' or user_realiza_02='$username' or 
                            user_realiza_03='$username' or user_realiza_04='$username' or 
                            user_realiza_05='$username'
                        ) and status in(150,250,350,450,550) ORDER BY ordensalida";
        $query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if ($num == 0) {
            echo "0";
            exit();
        }
        $json = array();
        $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $json[] = array(
                'seq' => $seq,
                'codinve' => $row['codinve'],
                'desart' => $row['desart'],
                'codubi' => $row['codubi'],
                'codmat' => $row['codmat'],
                'codlot' => $row['codlot'],
                'cantidad' => $row['cantidad'],
                'codrecep' => $row['codrecep'],
                'status' => $row['status'],
                'bodega' => $row['bodega'],
                'id_toma' => $row['id_toma']
            );
            $seq++;
        }
        $jsonstring = json_encode($json[0]);
        echo $jsonstring;
    }

    if (isset($_GET['codinvf'])) {
        $codinv = $_GET['codinvf'];
        $codubi = $_GET['codubi'];
        $codmat = $_GET['codmat'];
        // echo "SELECT * FROM tomas_inventario WHERE codmat='$codmat' AND codinve='$codinv' AND codubi='$codubi'";
        $query = mysqli_query($mysqli, "SELECT * FROM tomas_inventario WHERE codmat='$codmat' AND codinve='$codinv' AND codubi='$codubi' AND status IN ('150','250','350','450','550')") or die('Error en la consulta' . mysqli_error($mysqli));
        $json = array();
        $seq = 1;
        while ($row = mysqli_fetch_array($query)) {
            $json[] = array(
                'seq' => $seq,
                'codinve' => $row['codinve'],
                'desart' => $row['desart'],
                'codubi' => $row['codubi'],
                'codmat' => $row['codmat'],
                'codlot' => $row['codlot'],
                'cantidad' => $row['cantidad'],
                'codrecep' => $row['codrecep'],
                'status' => $row['status'],
                'codart' => $row['codart'],
                'id_toma' => $row['id_toma']
            );
            $seq++;
        }
        $jsonstring = json_encode($json[0]);
        echo $jsonstring;
    }

    if (isset($_GET['lista_usuarios_asignar'])) {
        $query = mysqli_query($mysqli, "SELECT * FROM usuarios WHERE 
                                            NOT EXISTS(SELECT 1 FROM tomas_inventario 
                                            WHERE
                                                (usuarios.username = tomas_inventario.user_realiza_01 OR
                                                usuarios.username = tomas_inventario.user_realiza_02 OR
                                                usuarios.username = tomas_inventario.user_realiza_03 OR 
                                                usuarios.username = tomas_inventario.user_realiza_04 OR 
                                                usuarios.username = tomas_inventario.user_realiza_05) AND 
                                                tomas_inventario.`status` IN ('150','250','350','450','550')) AND usuarios.permisos_acceso = 'inventario'") or die('Error en la consulta' . mysqli_error($mysqli));
        while ($row = mysqli_fetch_array($query)) {
            $data[] = $row;
        }

        echo json_encode($data);
    }
}

if ($metodo == 'POST') {
    if (isset($_POST['bulto'])) {
    }

    if (isset($_POST['usuario_asignar'])) {

        $usuario_asignar = $_POST['usuario_asignar'];
        $inventario = $_POST['inventario'];

        $error = 0;
        foreach ($inventario as $key) {

            $datos = explode('?', $key);
            $id_cons = $datos[0];
            $status = $datos[1];

            if ($status == '100') {
                $sql = "UPDATE `tomas_inventario` SET `user_realiza_01` = '$usuario_asignar', `status` = '150', fecha_realiza_01 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                $result = $mysqli->query($sql);
            } else if ($status == '200') {
                $sql = "UPDATE `tomas_inventario` SET `user_realiza_02` = '$usuario_asignar', `status` = '250', fecha_realiza_02 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                $result = $mysqli->query($sql);
            } else if ($status == '300') {
                $sql = "UPDATE `tomas_inventario` SET `user_realiza_03` = '$usuario_asignar', `status` = '350', fecha_realiza_03 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                $result = $mysqli->query($sql);
            } else if ($status == '400') {
                $sql = "UPDATE `tomas_inventario` SET `user_realiza_04` = '$usuario_asignar', `status` = '450', fecha_realiza_04 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                $result = $mysqli->query($sql);
            } else if ($status == '500') {
                $sql = "UPDATE `tomas_inventario` SET `user_realiza_05` = '$usuario_asignar', `status` = '550', fecha_realiza_05 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                $result = $mysqli->query($sql);
            }

            // echo $sql;

            if (!$result) {
                $error++;
            }
        }

        if ($error == 0) {
            echo 200;
        } else {
            echo 400;
        }
    }

    if (isset($_POST['enviar_toma'])) {
        $id_cons = $_POST['id_cons'];
        $estado = $_POST['estado'];
        $canti = $_POST['canti'];

        switch ($estado) {
            case '150':

                $verificar_cant_invent = verificar_cant_invent($mysqli, $id_cons, $canti);

                if (empty($verificar_cant_invent)) {
                    $sql = "UPDATE `tomas_inventario` SET `toma_01` = '$canti', `status` = '200', fecha_realiza_01 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                } else {
                    $sql = "UPDATE `tomas_inventario` SET `toma_01` = '$canti', `status` = '1000', fecha_realiza_01 = CURRENT_TIMESTAMP, toma_final = '$canti' WHERE `id_toma` = '$id_cons'";
                }

                break;

            case '250':
                $verificar_cant_invent = verificar_cant_invent($mysqli, $id_cons, $canti);

                if (empty($verificar_cant_invent)) {
                    $sql = "UPDATE `tomas_inventario` SET `toma_02` = '$canti', `status` = '300', fecha_realiza_02 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                } else {
                    $sql = "UPDATE `tomas_inventario` SET `toma_02` = '$canti', `status` = '1000', fecha_realiza_02 = CURRENT_TIMESTAMP, toma_final = '$canti' WHERE `id_toma` = '$id_cons'";
                }
                break;

            case '350':

                $verificar_cant_invent = verificar_cant_invent($mysqli, $id_cons, $canti);

                if (empty($verificar_cant_invent)) {
                    $sql = "UPDATE `tomas_inventario` SET `toma_03` = '$canti', `status` = '400', fecha_realiza_03 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                } else {
                    $sql = "UPDATE `tomas_inventario` SET `toma_03` = '$canti', `status` = '1000', fecha_realiza_03 = CURRENT_TIMESTAMP, toma_final = '$canti' WHERE `id_toma` = '$id_cons'";
                }

                break;

            case '450':

                $verificar_cant_invent = verificar_cant_invent($mysqli, $id_cons, $canti);

                if (empty($verificar_cant_invent)) {
                    $sql = "UPDATE `tomas_inventario` SET `toma_04` = '$canti', `status` = '500', fecha_realiza_04 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                } else {
                    $sql = "UPDATE `tomas_inventario` SET `toma_04` = '$canti', `status` = '1000', fecha_realiza_04 = CURRENT_TIMESTAMP, toma_final = '$canti' WHERE `id_toma` = '$id_cons'";
                }
                break;

            case '550':

                $verificar_cant_invent = verificar_cant_invent($mysqli, $id_cons, $canti);

                if (empty($verificar_cant_invent)) {
                    $sql = "UPDATE `tomas_inventario` SET `toma_05` = '$canti', `status` = '600', fecha_realiza_05 = CURRENT_TIMESTAMP WHERE `id_toma` = '$id_cons'";
                } else {
                    $sql = "UPDATE `tomas_inventario` SET `toma_05` = '$canti', `status` = '1000', fecha_realiza_05 = CURRENT_TIMESTAMP, toma_final = '$canti' WHERE `id_toma` = '$id_cons'";
                }
                break;
        }

        $result = $mysqli->query($sql);
        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }
}
