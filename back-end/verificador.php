<?php

include('../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];
require_once '../lib/PHPExcel/Classes/PHPExcel.php';

if ($metodo == 'POST') {

    if (isset($_POST['NIT'])) {

        $NIT = $_POST['NIT'];
        $NOMBRE = $_POST['NOMBRE'];
        $NRO_PEDIDO_CTE = $_POST['NRO_PEDIDO_CTE'];
        $NRO_DOCUMENTO_PEDIDO = $_POST['NRO_DOCUMENTO_PEDIDO'];
        $FECHA_PEDIDO = $_POST['FECHA_PEDIDO'];
        $FECHA_ENTREGA = $_POST['FECHA_ENTREGA'];
        $CODIGO_CLIENTE = $_POST['CODIGO_CLIENTE'];
        $NIT_DESTINATARIO = $_POST['NIT_DESTINATARIO'];
        $NOMBRE_DESTINATARIO = $_POST['NOMBRE_DESTINATARIO'];
        $DIRECCION_DESTINATARIO = $_POST['DIRECCION_DESTINATARIO'];
        $TELEFONO_DEST = $_POST['TELEFONO_DEST'];
        $CIUDAD_DEST = $_POST['CIUDAD_DEST'];
        $CODIGO_CLIENTE_REEXP = $_POST['CODIGO_CLIENTE_REEXP'];
        $DIRECCION_REEXP = $_POST['DIRECCION_REEXP'];
        $CIUDAD_REEXP = $_POST['CIUDAD_REEXP'];
        $BODEGA_ZONA_ORIGEN = $_POST['BODEGA_ZONA_ORIGEN'];
        $VALOR_ASEGURADO = $_POST['VALOR_ASEGURADO'];
        $NOMBRE_DESTINATARIO_REEXP = $_POST['NOMBRE_DESTINATARIO_REEXP'];
        $CODIGO_ARTICULO = $_POST['CODIGO_ARTICULO'];
        $DESCRIPCION_ARTICULO = $_POST['DESCRIPCION_ARTICULO'];
        $CANTIDAD = $_POST['CANTIDAD'];
        $PRESENTACION = $_POST['PRESENTACION'];
        $NRO_LOTE = $_POST['NRO_LOTE'];
        $FECHA_VTO = $_POST['FECHA_VTO'];
        $VR_UNITARIO = $_POST['VR_UNITARIO'];
        $OBSERVACION = $_POST['OBSERVACION'];
        $ACONDICIONAR = $_POST['ACONDICIONAR'];
        $DESCRIP_ACONDICIONAMIENTO = $_POST['DESCRIP_ACONDICIONAMIENTO'];
        $DIAS_CADUCIDAD = $_POST['DIAS_CADUCIDAD'];
        $STATUS = $_POST['STATUS'];

        if (isset($_POST['BLOQUEOS'])) {
            $BLOQUEOS = $_POST['BLOQUEOS'];
        } else {
            $BLOQUEOS = '';
        }
        $ORDEN_DE_COMPRA = $_POST['ORDEN_DE_COMPRA'];

        $insert_pedido = "INSERT INTO `pedidos_verificador`(`id`, `NIT`, `NOMBRE`, `NRO_PEDIDO_CTE`, `NRO_DOCUMENTO_PEDIDO`, `FECHA_PEDIDO`, `FECHA_ENTREGA`,
                                                        `CODIGO_CLIENTE`, `NIT_DESTINATARIO`, `NOMBRE_DESTINATARIO`, `DIRECCION_DESTINATARIO`, `TELEFONO_DEST`,
                                                        `CIUDAD_DEST`, `CODIGO_CLIENTE_REEXP`, `DIRECCION_REEXP`, `CIUDAD_REEXP`, `BODEGA_ZONA_ORIGEN`, 
                                                        `VALOR_ASEGURADO`, `NOMBRE_DESTINATARIO_REEXP`, `CODIGO_ARTICULO`, `DESCRIPCION_ARTICULO`, `CANTIDAD`,
                                                        `PRESENTACION`, `NRO_LOTE`, `FECHA_VTO`, `VR_UNITARIO`, `OBSERVACION`, `ACONDICIONAR`, 
                                                        `DESCRIP_ACONDICIONAMIENTO`, `DIAS_CADUCIDAD`, `STATUS`, `BLOQUEOS`, `ORDEN_DE_COMPRA`) 
                                                VALUES (null,'$NIT','$NOMBRE','$NRO_PEDIDO_CTE','$NRO_DOCUMENTO_PEDIDO','$FECHA_PEDIDO','$FECHA_ENTREGA',
                                                        '$CODIGO_CLIENTE','$NIT_DESTINATARIO','$NOMBRE_DESTINATARIO','$DIRECCION_DESTINATARIO','$TELEFONO_DEST',
                                                        '$CIUDAD_DEST','$CODIGO_CLIENTE_REEXP','$DIRECCION_REEXP','$CIUDAD_REEXP','$BODEGA_ZONA_ORIGEN',
                                                        '$VALOR_ASEGURADO','$NOMBRE_DESTINATARIO_REEXP','$CODIGO_ARTICULO','$DESCRIPCION_ARTICULO','$CANTIDAD',
                                                        '$PRESENTACION','$NRO_LOTE','$FECHA_VTO','$VR_UNITARIO','$OBSERVACION','$ACONDICIONAR',
                                                        '$DESCRIP_ACONDICIONAMIENTO','$DIAS_CADUCIDAD','$STATUS','$BLOQUEOS','$ORDEN_DE_COMPRA')";
        $result = $mysqli->query($insert_pedido);

        // if ($result) {
        //     echo 200;

        //     $json = json_encode($_POST);
        //     $curl = curl_init();

        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'http://129.146.151.238/orion/pedidos_bodega.php',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS => $json,
        //         CURLOPT_HTTPHEADER => array(
        //             'Content-Type: application/json'
        //         ),
        //     ));

        //     $response = curl_exec($curl);

        //     curl_close($curl);
        //     echo $response;
        // } else {
        //     echo 400;
        // }
    }

    if (isset($_POST['datos'])) {

        $datos = $_POST['datos'];
        // var_dump($datos);
        $bodega = $_POST['bodega'];

        // Se crea el objeto PHPExcel
        $objPHPExcel = new PHPExcel();

        // Se asignan las propiedades del libro
        $objPHPExcel->getProperties()->setCreator("Codedrinks") //Autor
            ->setLastModifiedBy("Codedrinks") //Ultimo usuario que lo modific¨®
            ->setTitle("Reporte Excel con PHP y MySQL")
            ->setSubject("Reporte Excel con PHP y MySQL")
            ->setDescription("Reporte de alumnos")
            ->setKeywords("Listado de Remisiones Pendientes")
            ->setCategory("Reporte excel");

        $titulosColumnas = array('CONSECUTIVO', 'NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO', 'FECHA_PEDIDO', 'FECHA_ENTREGA', 'CODIGO_CLIENTE', 'NIT_DESTINATARIO', 'NOMBRE_DESTINATARIO', 'DIRECCION_DESTINATARIO', 'TELEFONO_DEST', 'CIUDAD_DEST', 'CODIGO_CLIENTE_REEXP', 'DIRECCION_REEXP', 'CIUDAD_REEXP', 'BODEGA_ZONA_ORIGEN', 'VALOR_ASEGURADO', 'NOMBRE_DESTINATARIO_REEXP', 'CODIGO_ARTICULO', 'DESCRIPCION_ARTICULO', 'CANTIDAD', 'PRESENTACION', 'NRO_LOTE', 'FECHA_VTO', 'VR_UNITARIO', 'OBSERVACION', 'ACONDICIONAR(SN)', 'DESCRIP_ACONDICIONAMIENTO', 'DIAS_CADUCIDAD', 'STATUS', 'BLOQUEOS', 'NRO_ORDEN_COMPRA');

        // Se agregan los titulos del reporte
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1',  utf8_encode($titulosColumnas[0]))
            ->setCellValue('B1',  utf8_encode($titulosColumnas[1]))
            ->setCellValue('C1',  utf8_encode($titulosColumnas[2]))
            ->setCellValue('D1',  utf8_encode($titulosColumnas[3]))
            ->setCellValue('E1',  utf8_encode($titulosColumnas[4]))
            ->setCellValue('F1',  utf8_encode($titulosColumnas[5]))
            ->setCellValue('G1',  utf8_encode($titulosColumnas[6]))
            ->setCellValue('H1',  utf8_encode($titulosColumnas[7]))
            ->setCellValue('I1',  utf8_encode($titulosColumnas[8]))
            ->setCellValue('J1',  utf8_encode($titulosColumnas[9]))
            ->setCellValue('K1',  utf8_encode($titulosColumnas[10]))
            ->setCellValue('L1',  utf8_encode($titulosColumnas[11]))
            ->setCellValue('M1',  utf8_encode($titulosColumnas[12]))
            ->setCellValue('N1',  utf8_encode($titulosColumnas[13]))
            ->setCellValue('O1',  utf8_encode($titulosColumnas[14]))
            ->setCellValue('P1',  utf8_encode($titulosColumnas[15]))
            ->setCellValue('Q1',  utf8_encode($titulosColumnas[16]))
            ->setCellValue('R1',  utf8_encode($titulosColumnas[17]))
            ->setCellValue('S1',  utf8_encode($titulosColumnas[18]))
            ->setCellValue('T1',  utf8_encode($titulosColumnas[19]))
            ->setCellValue('U1',  utf8_encode($titulosColumnas[20]))
            ->setCellValue('V1',  utf8_encode($titulosColumnas[21]))
            ->setCellValue('W1',  utf8_encode($titulosColumnas[22]))
            ->setCellValue('X1',  utf8_encode($titulosColumnas[23]))
            ->setCellValue('Y1',  utf8_encode($titulosColumnas[24]))
            ->setCellValue('Z1',  utf8_encode($titulosColumnas[25]))
            ->setCellValue('AA1',  utf8_encode($titulosColumnas[26]))
            ->setCellValue('AB1',  utf8_encode($titulosColumnas[27]))
            ->setCellValue('AC1',  utf8_encode($titulosColumnas[28]))
            ->setCellValue('AD1',  utf8_encode($titulosColumnas[29]))
            ->setCellValue('AE1',  utf8_encode($titulosColumnas[30]))
            ->setCellValue('AF1',  utf8_encode($titulosColumnas[31]))
            ->setCellValue('AG1',  utf8_encode($titulosColumnas[32]));

        $ci = 2;
        $a = 1;

        foreach ($datos as $key) {
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A' . $ci,  $a)
                ->setCellValue('B' . $ci,  $key['NIT'])
                ->setCellValue('C' . $ci,  $key['NOMBRE'])
                ->setCellValue('D' . $ci,  $key['NRO_PEDIDO_CTE'])
                ->setCellValue('E' . $ci,  $key['NRO_DOCUMENTO_PEDIDO'])
                ->setCellValue('F' . $ci,  $key['FECHA_PEDIDO'])
                ->setCellValue('G' . $ci,  $key['FECHA_ENTREGA'])
                ->setCellValue('H' . $ci,  $key['CODIGO_CLIENTE'])
                ->setCellValue('I' . $ci,  $key['NIT_DESTINATARIO'])
                ->setCellValue('J' . $ci,  $key['NOMBRE_DESTINATARIO'])
                ->setCellValue('K' . $ci,  $key['DIRECCION_DESTINATARIO'])
                ->setCellValue('L' . $ci,  $key['TELEFONO_DEST'])
                ->setCellValue('M' . $ci,  $key['CIUDAD_DEST'])
                ->setCellValue('N' . $ci,  $key['CODIGO_CLIENTE_REEXP'])
                ->setCellValue('O' . $ci,  $key['DIRECCION_REEXP'])
                ->setCellValue('P' . $ci,  $key['CIUDAD_REEXP'])
                ->setCellValue('Q' . $ci,  $key['BODEGA_ZONA_ORIGEN'])
                ->setCellValue('R' . $ci,  $key['VALOR_ASEGURADO'])
                ->setCellValue('S' . $ci,  $key['NOMBRE_DESTINATARIO_REEXP'])
                ->setCellValue('T' . $ci,  $key['CODIGO_ARTICULO'])
                ->setCellValue('U' . $ci,  $key['DESCRIPCION_ARTICULO'])
                ->setCellValue('V' . $ci,  $key['CANTIDAD'])
                ->setCellValue('W' . $ci,  $key['PRESENTACION'])
                ->setCellValue('X' . $ci,  $key['NRO_LOTE'])
                ->setCellValue('Y' . $ci,  $key['FECHA_VTO'])
                ->setCellValue('Z' . $ci,  $key['VR_UNITARIO'])
                ->setCellValue('AA' . $ci,  $key['OBSERVACION'])
                ->setCellValue('AB' . $ci,  $key['ACONDICIONAR'])
                ->setCellValue('AC' . $ci,  $key['DESCRIP_ACONDICIONAMIENTO'])
                ->setCellValue('AD' . $ci,  $key['DIAS_CADUCIDAD'])
                ->setCellValue('AE' . $ci,  $key['STATUS'])
                ->setCellValue('AF' . $ci,  (!isset($key['BLOQUEOS'])?'':$key['BLOQUEOS']))
                ->setCellValue('AG' . $ci,  $key['ORDEN_DE_COMPRA']);

            $ci++;
            $a++;
            $np = $key['NRO_DOCUMENTO_PEDIDO'];
        }

        $objPHPExcel->getActiveSheet()->setTitle('pedido');
        $objPHPExcel->setActiveSheetIndex(0);

        switch ($bodega) {
            case 'P001':
                $name = 'PEDIDO' . $np . 'C.xls';
                $name = str_replace(' ', '', $name);

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save($name);

                $file = $name;
                $fp = fopen($file, 'r');
                
                if(!$fp){
                    echo "el archivo no abre";
                }

                $cid = ftp_connect("129.146.151.214");
                // Luego creamos un login al mismo con nuestro usuario y contraseña
                // $resultado = ftp_login($cid, "userA", "root123");
                $resultado = ftp_login($cid, "orion", "root123");

                if ((!$cid) || (!$resultado)) {
                    echo "Fallo en la conexión";
                    die;
                } else {
                    ftp_fput($cid, $file, $fp, FTP_ASCII);
                    echo 'Excel cargado satisfactoriamente';
                }

                break;

            case 'P002':
                $name = 'PEDIDO' . $np . 'L.xls';
                $name = str_replace(' ', '', $name);

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save($name);

                $file = $name;
                $fp = fopen($file, 'r');
                
                if(!$fp){
                    echo "el archivo no abre";
                }

                $cid = ftp_connect("129.146.151.214");
                // Luego creamos un login al mismo con nuestro usuario y contraseña
                $resultado = ftp_login($cid, "orion", "root123");

                if ((!$cid) || (!$resultado)) {
                    echo "Fallo en la conexión";
                    die;
                } else {
                    ftp_fput($cid, $file, $fp, FTP_ASCII);
                    echo 'Excel cargado satisfactoriamente';
                }

                break;

            case 'P003':
                $name = 'PEDIDO' . $np . 'A.xls';
                $name = str_replace(' ', '', $name);

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save($name);

                echo $file = $name;
                $fp = fopen($file, 'r');
                
                if(!$fp){
                    echo "el archivo no abre";
                }

                $cid = ftp_connect("129.146.151.214");
                // Luego creamos un login al mismo con nuestro usuario y contraseña
                // $resultado = ftp_login($cid, "user3", "root123");
                $resultado = ftp_login($cid, "orion", "root123");

                if ((!$cid) || (!$resultado)) {
                    echo "Fallo en la conexión";
                    die;
                } else {
                    ftp_fput($cid, $file, $fp, FTP_ASCII);
                    echo 'Excel cargado satisfactoriamente';
                }
                break;
        }
    }
} else if ($metodo == 'GET') {
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
}
