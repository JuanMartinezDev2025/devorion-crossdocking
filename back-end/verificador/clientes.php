<?php 
include('../../config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];

if($metodo=='GET'){
    // echo "asdasdasd";
    if(isset($_GET['clientes'])){
        $sql="SELECT * FROM clientes";
        $result = $mysqli->query($sql);
        $resultArray = array();
        foreach($result as $key){
            $resultArray[] = $key;
        }
        echo json_encode($resultArray);
    }
	if(isset($_GET['consulta'])){
		$div=$_GET['cod_cliente'];
        $sql="SELECT c.id FROM clientes c, divisiones_ip6 d WHERE c.nit = d.NIF and d.CODDIV = '$div'";
		$result=mysqli_query($mysqli, $sql) or die('Error en consulta'.mysqli_error($mysqli));
		$dato=mysqli_fetch_array($result);
		echo $dato['id'];
    }
    if(isset($_GET['datoCliente'])){
        $cliente = $_GET['datoCliente'];
        $sql="SELECT * FROM clientes WHERE id = '$cliente'";
        $result = $mysqli->query($sql);
        foreach($result as $key){
            $resultArray = $key['clase'];
        }
        echo $resultArray;
    }
    //Divisiones 
    if(isset($_GET['divisiones'])){
        $sql="SELECT * FROM divisiones_ip6";
        $result = $mysqli->query($sql);
        $resultArray = array();
        foreach($result as $key){
            $resultArray[] = $key;
        }
        echo json_encode($resultArray);
    }
    
    if(isset($_GET['cod'])){
        $cod = $_GET['cod']; $datos='';
        print_r( $cod);
    }
}
if($metodo=='POST'){
    if (isset($_POST['cliente'])) {
        $cliente = $_POST['cliente'];
        $bodega = $_POST['bodega'];
        $acodorec = $_POST['acodorec'];
        $alinrec = $_POST['alinrec'];
        $atipo = $_POST['atipo'];
        $acodalbt = $_POST['acodalbt'];
        $adest = $_POST['adest'];
        $acodp = $_POST['acodp'];
        $acodalbpr = $_POST['acodalbpr'];
        $afecha = $_POST['afecha'];
        $ahora = $_POST['ahora'];
        $ainfoext = $_POST['ainfoext'];
        $aseqlin = $_POST['aseqlin'];
        $acodart = $_POST['acodart'];
        $adesart = $_POST['adesart'];
        $acantidad = $_POST['acantidad'];
        $acodlot = $_POST['acodlot'];
        $acaduci = $_POST['acaduci'];
        $ainfoextl = $_POST['ainfoextl'];
        foreach($acodorec as $i => $item) {
            $v1 = $alinrec[$i]; $v2 = $acodorec[$i]; $v3 = $atipo[$i]; $v4 = $acodalbt[$i];
            $v5 = $adest[$i]; $v6 = $acodp[$i]; $v7 = $acodalbpr[$i]; $v8 = $afecha[$i];
            $v9 = $ahora[$i]; $v10 = $ainfoext[$i]; $v11 = $aseqlin[$i]; $v12 = $acodart[$i];
            $v13 = $adesart[$i]; $v14 = $acantidad[$i]; $v15 = $acodlot[$i]; $v16 = $acaduci[$i]; $v17 = $ainfoextl[$i];
            
            
            $url = 'http://129.146.161.23/api/registra_recepcion.php';
            $postData = array(
                'bodega' => $bodega,
                'cliente' => $cliente,
                'campo1' => $v1,
                'campo2' => $v2,
                'campo3' => $v3,
                'campo4' => $v4,
                'campo5' => $v5,
                'campo6' => $v6,
                'campo7' => $v7,
                'campo8' => $v8,
                'campo9' => $v9,
                'campo10' => $v10,
                'campo11' => $v11,
                'campo12' => $v12,
                'campo13' => $v13,
                'campo14' => $v14,
                'campo15' => $v15,
                'campo16' => $v16,
                'campo17' => $v17,
            );
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
            $result = curl_exec($curl);
            curl_close($curl);
            echo $result;
        }
    } else {
        echo 'No se recibió ningún array';
    }
}
?>