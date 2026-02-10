<?php
//error_reporting(0);
include('../../config/database.php');
include('funciones.php');
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    $json[] = array(
        'code' => 401,
        'message' => 'Error in user or password'
    );
    $jsonstring = json_encode($json);
    echo $jsonstring;
}

if ($metodo == 'POST') {
    
    $cod_art = $_POST['codigo'];
    $desc_art = $_POST['nombre'];
    $pesobuni = $_POST['pesobuni'];
    $pesonuni = $_POST['pesonuni'];
    $anchouni = $_POST['anchouni'];
    $largouni = $_POST['largouni'];
    $altouni = $_POST['altouni'];
    $unicaja = $_POST['unicaja'];
    $pesobcaja = $_POST['pesobcaja'];
    $largocaja = $_POST['largocaja'];
    $anchocaja = $_POST['anchocaja'];
    $altocaja = $_POST['altocaja'];
    $unipallet = $_POST['unipallet'];
    $tipoprod = $_POST['tipoprod'];
    $almacenamiento = $_POST['almacenamiento'];
    $ecommerce = $_POST['ecommerce'];
    $cliente = $_POST['cliente'];
    $ordsalaut = $_POST['ordsalaut'];
    $tumbable = $_POST['tumbable'];
    $tiporecep = $_POST['tiporecep'];
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];
    $fecha_proceso = date("Y-m-d H:i:s");
    $m = substr($fecha_proceso, 5, 2);
    $d = substr($fecha_proceso, 8, 2);
    $y = substr($fecha_proceso, 0, 4);
    $jd = GregorianToJD($m, $d, $y);
    $hora = substr($fecha_proceso, 11, 5);

    //Validar usuario 
    if (validaUser($usuario, $clave, $mysqli, $cliente)) {
        //Validacion de campos
        if ($cod_art == '' || strlen($cod_art) > 15) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento codigo esta vacio o excede los 15 caracteres permitidos'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($desc_art == '' || strlen($desc_art) > 60) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento nombre esta vacio o excede los 60 caracteres permitidos'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($pesobuni == '' || is_numeric($pesobuni) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento pesobuni esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($pesonuni == '' || is_numeric($pesonuni) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento pesonuni esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($anchouni == '' || is_numeric($anchouni) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento anchouni esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($largouni == '' || is_numeric($largouni) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento largouni esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($altouni == '' || is_numeric($altouni) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento altouni esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($unicaja == '' || is_numeric($unicaja) != 1) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento unicaja esta vacio o no es un numero valido, decimales usar punto'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($tipoprod == '' || strlen($tipoprod) > 20) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento tipoprod esta vacio o excede los 20 caracteres permitidos'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($cliente == '' || strlen($cliente) > 4) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento cliente esta vacio o excede los 4 caracteres permitidos'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if ($tiporecep == '' || strlen($tiporecep) > 20) {
            $json[] = array(
                'code' => 400,
                'message' => 'Argumento tiporecep esta vacio o no excede los 20 caracteres permitidos'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }
        if (validaCodigo($cod_art, $mysqli)) {
            $json[] = array(
                'code' => 409,
                'message' => 'Se esta intentando crear un codigo de articulo que ya existe, por favor validar.'
            );
            $jsonstring = json_encode($json);
            exit($jsonstring);
        }

        $sql ="INSERT INTO XIPARTICULOSIN VALUES (null, '$cod_art','$desc_art','$pesobuni','$pesonuni','$anchouni',
            '$largouni','$altouni','$unicaja','$pesobcaja','$largocaja','$anchocaja','$altocaja','$unipallet',
            '$tipoprod','$almacenamiento','$ecommerce','$cliente','$ordsalaut','$tumbable','$tiporecep','200',
            'OK','$jd','$hora','$usuario','$jd','$hora','','','','','','')";
        $result = $mysqli->query($sql);

        $json[] = array(
            'code' => 200,
            'message' => 'Traferencia exitosa'
        );
        $jsonstring = json_encode($json);
        echo $jsonstring;
    } else {
        $json[] = array(
            'code' => 401,
            'message' => 'Error in user or password'
        );
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }
}
