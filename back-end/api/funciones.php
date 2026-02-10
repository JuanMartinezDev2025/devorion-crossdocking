<?php
function validaUser($user, $password , $mysqli, $cliente){

    $sql="SELECT username FROM XIPUSER WHERE 
        active=1 AND username='$user' AND 
        password='$password' AND coddiv='$cliente'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    if(empty($resultarray)){
        return false;
    }else{
        return true;
    }
}
//valida codigo articulo
function validaCodigo($codigo , $mysqli){

    $c = $codigo;

    $sql = "SELECT codigo FROM XIPARTICULOSIN WHERE codigo='$c'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    // var_dump($resultarray);

    if(empty($resultarray)){
        return false;
    }else{
        return true;
    }
}
//Validad codigo destinatario cliente
function validaCodigoC($codigo , $mysqli){
    $sql = "SELECT CLIENTE FROM XIPDESTINATARIOS WHERE CLIENTE='$codigo'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    if(empty($resultarray)){
        return false;
    }else{
        return true;
    }
}
//Valida codigo pedido
function validaCodigoP($codigo , $mysqli){
    $sql = "SELECT CODPED FROM XIPCABPEDIDOS WHERE CODPED='$codigo'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    if(empty($resultarray)){
        return false;
    }else{
        return true;
    }
}

function datos_division($mysqli, $cod_div){
    $sql = "SELECT * FROM divisiones_ip6 WHERE CODDIV = '$cod_div'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    return $resultarray;
}

function calcular_cajas_remesa($mysqli, $remesa){
    $sql = "SELECT * FROM `bultos_calcu_cajas` WHERE remesa = '$remesa'";
    $result=$mysqli->query($sql);
    $resultarray = array();
    foreach($result as $key){
        $resultarray[] = $key;
    }

    return $resultarray;
}
?>
