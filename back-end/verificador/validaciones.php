<?php
include('../../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {

    if (isset($_GET['pobla'])) {
        $d = mysqli_real_escape_string($mysqli, $_GET['pobla']);
        $mysqli->set_charset("utf8");
        $sql = "SELECT * FROM `provincias` WHERE dato_real='$d'";
        $query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
        $num = mysqli_num_rows($query);
        if ($num == 0) {
            echo "0";
        } else {
            $row = mysqli_fetch_array($query);
            $rst = $row['dato_cliente'];
            echo $rst;
        }
    }

    if (isset($_GET['cod_art'])) {
        $cod_art = $_GET['cod_art'];
        $sql = "SELECT `codartdiv` FROM `saldos_pharex` WHERE `codartdiv` ='$cod_art' and calificacion LIKE '0000%'";
        $result = $mysqli->query($sql); 
        $dato1 = $result->fetch_assoc(); 
        if ($result) { 
            if (!empty($dato1)) {
                echo $dato1['codartdiv']; 
            } else {
                echo "0";
            }
        } else {
            echo "Error en la consulta: " . $mysqli->error; 
        }
    }
    if (isset($_GET['cod_art_old'])) {
        $cod_art = $_GET['cod_art'];
        $sql = "SELECT `CODARTDIV` FROM `articulos_ip6` WHERE `CODARTDIV` ='$cod_art'";
        $result = $mysqli->query($sql); 
        $dato1 = $result->fetch_assoc(); 
        if ($result) { 
            if (!empty($dato1)) {
                echo $dato1['CODARTDIV']; 
            } else {
                echo "0";
            }
        } else {
            echo "Error en la consulta: " . $mysqli->error; 
        }
    }

    if (isset($_GET['nif'])) {
        $nif = $_GET['nif'];
        $sql = "SELECT `NIF` FROM `divisiones_ip6` WHERE NIF = '$nif'";
        $result = mysqli_query($mysqli, $sql);
        $dato = mysqli_fetch_assoc($result);
        // var_dump($dato);
        if (!empty($dato)) {
            echo $dato['NIF'];
        } else {
            echo "0";
        }
    }

    if (isset($_GET['cod_art'])) {
        $cod_art = $_GET['cod_art'];
        $sql = "SELECT `CODARTDIV` FROM `articulos_ip6` WHERE CODARTDIV = '$cod_art'";
        $result = mysqli_query($mysqli, $sql);
        $dato = mysqli_fetch_assoc($result);
        // var_dump($dato);
        if (!empty($dato)) {
            echo $dato['CODARTDIV'];
        } else {
            echo "0";
        }
    }

    // if (isset($_GET['cod_art'])) {
    // $cod_art = $_GET['cod_art'];
    // $sql1 = "SELECT * FROM `articulos_ip6` WHERE CODARTDIV ='$cod_art'";
    // $result1 = $mysqli->query($sql1);
    // $resultarray1 = array();
    // foreach 
    // ($result1 as $key) {
    // $resultarray1[] = $key;
    //     }
    // // if (!empty($resultarray1)) {
    //     //  echo $resultarray1;
    // //} else {
    // //    echo "0";
    // //}
    // // var_dump($resultarray1);
    // header('Content-Type: application/json');
    // echo json_encode($resultarray1);


   // }


}
