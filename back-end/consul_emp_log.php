<?php 

include('../config/database.php');
$metodo = $_SERVER['REQUEST_METHOD'];

if($metodo == 'GET'){
    if (isset($_GET['emp_log'])) {
        if($_GET['emp_log']=='Solistica'){

            $emp_log = $_GET['emp_log'];
            
            $sql = "SELECT * FROM tmp_solistica";
            $result = $mysqli->query($sql);
            $resultarray = array();

            foreach($result as $key){
                $resultarray[] = $key;
            }

            echo json_encode($resultarray);
        }
    }
}

if (isset($_GET['nro_guia'])) {
    
}
if (isset($_POST['nro_guia'])) {

}


?>