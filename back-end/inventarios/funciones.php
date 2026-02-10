<?php

function verificar_cant_invent($mysqli, $id_toma, $cant){
    $sql = "SELECT * FROM tomas_inventario WHERE id_toma = '$id_toma' AND (cantidad = $cant OR toma_01 = $cant OR toma_02 = $cant OR toma_03 = $cant OR toma_04 = $cant OR toma_05 = $cant)";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}
