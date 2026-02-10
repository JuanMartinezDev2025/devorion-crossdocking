<?php


	
function registrarTrackingEstado($mysqli, $numero_pedido, $usuario, $estado) {
    $stmt = $mysqli->prepare("INSERT INTO tracking_pedidos_crossdocking (numero_pedido, usuario, estado) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $numero_pedido, $usuario, $estado);
    $stmt->execute();
    $stmt->close();
}

function integrarLogitrack($data){
	
	// Convertir a x-www-form-urlencoded
				$postFields = http_build_query($data);
				$ch = curl_init('https://logitrack.systemsolutions.com.co/back-end/guias.php');
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
					'Content-Type: application/x-www-form-urlencoded'
				]);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

				$response = curl_exec($ch);
				
				$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				$error = curl_error($ch);
				curl_close($ch);	
}

function integrarLandfast($data){
	
	
	
	$lista_bultos = lista_bultos($data['ped_cliente'], '0101','');
	
	print_r($lista_bultos);
	
	 $datos_json = '{
                    "CodigoPedido": "'.$data['ped_cliente'].'",
                    "CodigoLineaDistribucion": "0101",
                    "Factura": "'.$data['ped_cliente'].'",
                    "CodigoClienteOrigen": "LFPHA",
                    "NombreClienteOrigen": "PHAREX SA",
                    "DireccionClienteOrigen": "Parq Ind Celta, Bodega 10, Pharex Celta",
                    "TelefonoClienteOrigen": "00000000",
                    "CodigoPoblacionOrigen": "00011001",
                    "CodigoClienteDestino": "'.$data['ped_cliente'].'",
                    "NombreClienteDestino": "'.$data['nom_cliente'].'",
                    "RequiereFactura": "true",
                    "DireccionClienteDestino": "'.$data['dir_cliente'].'",
                    "TelefonoClienteDestino": "'.$data['telefono_ref'].'",
                    "CodigoPoblacionDestino": "'.'00011001'.'",
                    "CodigoServicio": 1,
                    "ValorDeclarado": '.$data['telefono_ref'].',
                    "Observacion": "",
                    "Piezas": 0,
                    "Neveras": '.$data['frio'].',
                    "Sistemas": 0,
                    "Cajas": '.$data['total'].',
                    "InformacionAdicional": [
                    {
                        "CodigoParametro": 1,
                        "NombreParametro": "Pedido",
                        "Valor": "'.$data['ped_cliente'].'"
                    },
                    {
                        "CodigoParametro": 998,
                        "NombreParametro": "Cantidad de documentos",
                        "Valor": "3"
                    }
                    ],
                    "DetallePedido":,
                    "InformacionEtiqueta": '.$lista_bultos.'
                }';
				
				exit;
	
	// Convertir a x-www-form-urlencoded
				$postFields = http_build_query($data);
				$ch = curl_init('https://logitrack.systemsolutions.com.co/back-end/guias.php');
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
					'Content-Type: application/x-www-form-urlencoded'
				]);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

				$response = curl_exec($ch);
				
				$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				$error = curl_error($ch);
				curl_close($ch);	
}

function lista_bultos( $pedido, $division, $serie_expe)
{
	include('database.php');
    // 1️⃣ Tomamos los bultos desde tu tabla bultos_crossdocking
    $sql = "SELECT * FROM bultos_crossdocking WHERE pedido = '$pedido'";
    $result = $mysqli->query($sql);
	
    $resultarray = array();

   
    $i = 0;
    foreach ($result as $key) {

        $resultarray[$i]["NombreEmpresa"] = 'Abbott' ?: ''; // si no hay datos queda en blanco
        $resultarray[$i]["CodigoBulto"] = $key['id'] ?? ''; // Usamos ID como código de bulto
        $resultarray[$i]["NrBulto"] = ($i+1); // número de bulto incremental
        $resultarray[$i]["Peso"] = $key['peso'] ?? ''; // si no tiene peso queda en blanco
        $resultarray[$i]["Serie"] = '' ?: '';
        $resultarray[$i]["Ubicacion"] = ''; // No existe en tu tabla
        $resultarray[$i]["Zona"] = ''; // No existe en tu tabla

        $i++;
    }

    return $resultarray;
}

?>