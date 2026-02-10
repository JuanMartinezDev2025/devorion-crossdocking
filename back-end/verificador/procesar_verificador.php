<?php 
include('../../config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];
//session_start();

//$usuario = $_SESSION['username'];
$usuario = '';

if($metodo =='GET'){
	if(isset($_GET['consul_verificador'])){
		$user = $_GET['user'];
		$sql = "SELECT ID_CONS,CODIGO_CLIENTE,NRO_DOCUMENTO_PEDIDO,NRO_PEDIDO_CTE,NOMBRE_DESTINATARIO,BLOQUEOS,FECHA_PEDIDO, DIRECCION_DESTINATARIO, CIUDAD_DEST, OBSERVACION FROM `xipveripedidos` WHERE ESTADO != 1000 AND  USUARIO = '$user' GROUP BY NRO_PEDIDO_CTE;";
		$result = $mysqli->query($sql);
		$resultarray = array();

		if($result->num_rows > 0){
			foreach ($result as $key){
				$pedido = $key['NRO_PEDIDO_CTE'];
				$id_cons = $key['ID_CONS'];
				$codigo_cliente = $key['CODIGO_CLIENTE'];
				$numero_pedido_cliente = $key['NRO_PEDIDO_CTE'];
				$nombre_destinatario = $key['NOMBRE_DESTINATARIO'];
				$fecha_pedido = $key['FECHA_PEDIDO'];
				$query = mysqli_query($mysqli, "SELECT * FROM `xipveripedidos` WHERE NRO_PEDIDO_CTE = '$pedido' AND ESTADO = 200");
				$num = mysqli_num_rows($query);
				if($num == 0 ){
					$btn = '<button onclick="setDataModalVerificador(\''.$pedido.'\')" class="btn btn-primary ri-file-info-line" data-toggle="modal" data-target="#tablaDetalle1"></button>';
				}else{
					$btn = '<a href="#" onclick="actualizarDatosConfirmar(\''.$id_cons.'\', \''.$codigo_cliente.'\' , \''.$numero_pedido_cliente.'\' , \''.$nombre_destinatario.'\' , \''.$fecha_pedido.'\')" class="btn btn-success ri-checkbox-circle-fill" data-toggle="modal" data-target="#modal_confirmar"></a>';
				}
				$resultarray[] = array(
					array('name' => 'ID_CONS', 'value' => $key['ID_CONS']),
					array('name' => 'CODIGO_CLIENTE', 'value' => $key['CODIGO_CLIENTE']),
					// array('name' => 'NRO_DOCUMENTO_PEDIDO', 'value' => $key['NRO_DOCUMENTO_PEDIDO']),	
					array('name' => 'NRO_PEDIDO_CTE', 'value' => $key['NRO_PEDIDO_CTE']),
					array('name' => 'NOMBRE_DESTINATARIO', 'value' => $key['NOMBRE_DESTINATARIO']),		
                    array('name' => 'FECHA_PEDIDO', 'value' => $key['FECHA_PEDIDO']),
                    array('name' => 'DIRECCION_DESTINATARIO', 'value' => $key['DIRECCION_DESTINATARIO']),
                    array('name' => 'CIUDAD_DEST', 'value' => $key['CIUDAD_DEST']),
					array('name' => 'OBSERVACION', 'value' => $key['OBSERVACION']),
					array('name' => 'BTN', 'value' => $btn),

							
				);
			}
		}
		header('Content-Type: application/json');
		echo json_encode($resultarray);
	}

	if(isset($_GET['consul_modal'])){
		$NRO_PEDIDO_CTE = $_GET['NRO_PEDIDO_CTE'];
		$sql = "SELECT * FROM `xipveripedidos` WHERE NRO_PEDIDO_CTE = '$NRO_PEDIDO_CTE' ";
		$result = $mysqli->query($sql);
		$resultArray = array();
	
		if($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				$resultArray[] = $row;
			}
		}
		echo json_encode($resultArray);
	}

	if (isset($_GET['consul_select_modal'])) {
		$sql = "SELECT * FROM `calificaciones`";
		$result = $mysqli->query($sql);
		$result_array = array();
	
		while ($row = $result->fetch_assoc()) {
			$result_array[] = $row;
		}
	
		echo json_encode($result_array);  
	}
}


if($metodo =='POST'){
	if(isset($_POST['datos'])){
		$arreglo_general = $_POST['datos'];
		$user = 'USER'.$_POST['user'];
		$bodega = $_POST['bodega'];
		$lista_datos = [];

		// Recorre la colleccion de datos para insertar
		for ($i=0; $i < count($arreglo_general); $i++) { 
			$CONSECUTIVO = $arreglo_general[$i][0];
			$NIT = $arreglo_general[$i][1];
			$NOMBRE = $arreglo_general[$i][2];
			$NRO_PEDIDO = $arreglo_general[$i][3];
			$NRO_DOC_PED = $arreglo_general[$i][4];
			$FECHA_PEDIDO = $arreglo_general[$i][5];
			$FECHA_ENTREGA = $arreglo_general[$i][6];
			$COD_CLIENTE = $arreglo_general[$i][7];
			$NIT_DEST = $arreglo_general[$i][8];
			$NOMBRE_DEST = $arreglo_general[$i][9];
			$DIRECCION_DEST = $arreglo_general[$i][10];
			$TELEFONO_DEST = $arreglo_general[$i][11];
			$CIUDAD_DEST = $arreglo_general[$i][12];
			$VALOR_ASEGURADO = $arreglo_general[$i][13];
			$CODIGO_ARTICULO = $arreglo_general[$i][14];
			$DESCRIPCION_ARTICULO = $arreglo_general[$i][15];
			$CANTIDAD = $arreglo_general[$i][16];
			$PRESENTACION = $arreglo_general[$i][17];
			$NRO_LOTE = $arreglo_general[$i][18];
			$VR_UNITARIO = $arreglo_general[$i][19];
			$ACONDICIONAR = $arreglo_general[$i][20];
			$DESCRIP_ACOND = $arreglo_general[$i][21];
			$BLOQUEOS = $arreglo_general[$i][22];
			$NRO_ORDEN_COMPRA = $arreglo_general[$i][23];
			$ERROR = $arreglo_general[$i][24];
			
			
			$select_div = mysqli_query($mysqli, "SELECT CODDIV FROM `divisiones_ip6` WHERE NIF = '$NIT'");
			$dato_div = mysqli_fetch_array($select_div);
			$division = $dato_div["CODDIV"]; 
			
			$select_art = mysqli_query($mysqli, "SELECT DESART FROM `articulos_ip6` WHERE CODDIV = '$division' and CODARTDIV='$CODIGO_ARTICULO'");
			$dato_art = mysqli_fetch_array($select_art);
			$desart = $dato_art["DESART"]; 


			$sql = "INSERT INTO `xipveripedidos`(`CONSECUTIVO`, `NIT`, `NOMBRE`, `NRO_PEDIDO_CTE`, `NRO_DOCUMENTO_PEDIDO`, `FECHA_PEDIDO`, `FECHA_ENTREGA`, `CODIGO_CLIENTE`, 
								`NIT_DESTINATARIO`, `NOMBRE_DESTINATARIO`, `DIRECCION_DESTINATARIO`, `TELEFONO_DEST`, `CIUDAD_DEST`, `CODIGO_CLIENTE_REEXP`, `DIRECCION_REEXP`, 
								`CIUDAD_REEXP`, `BODEGA_ZONA_ORIGEN`, `VALOR_ASEGURADO`, `NOMBRE_DESTINATARIO_REEXP`, `CODIGO_ARTICULO`, `DESCRIPCION_ARTICULO`, `CANTIDAD`, `PRESENTACION`, 
								`NRO_LOTE`, `FECHA_VTO`, `VR_UNITARIO`, `OBSERVACION`, `ACONDICIONAR(SN)`, `DESCRIP_ACONDICIONAMIENTO`, `DIAS_CADUCIDAD`, `ESTADO`, `BLOQUEOS`, 
								`ORDEN_DE_COMPRA`, `CITA`, `FECHA_CITA`, `HORA_CITA`,`USUARIO`) 
								VALUES 
								('$CONSECUTIVO','$NIT','$NOMBRE','$NRO_PEDIDO','$NRO_DOC_PED','$FECHA_PEDIDO','$FECHA_ENTREGA','$COD_CLIENTE',
								'$NIT_DEST','$NOMBRE_DEST','$DIRECCION_DEST','$TELEFONO_DEST','$CIUDAD_DEST','','',
								'','$bodega','$VALOR_ASEGURADO','','$CODIGO_ARTICULO','$desart','$CANTIDAD','$PRESENTACION',
								'$NRO_LOTE','','$VR_UNITARIO','','$ACONDICIONAR','$DESCRIP_ACOND','','100','$BLOQUEOS',
								'$NRO_ORDEN_COMPRA','','','','$user')";
			echo $sql;
			$result = $mysqli->query($sql);

			// Acomular valores insertados
			$lista_datos[] = [
				'NRO_PEDIDO' => $NRO_PEDIDO,
				'NOMBRE' => $NOMBRE,
				'DIRECCION_DEST' => $DIRECCION_DEST,
				'NOMBRE_DEST' => $NOMBRE_DEST,
				'CODIGO_ARTICULO' => $CODIGO_ARTICULO,
				'NRO_LOTE' => $NRO_LOTE,
				'CANTIDAD' => $CANTIDAD,
				'CODDIV' => $division,
			];
		}
		// Enviar valores al correo
		$payload = json_encode(['datos' => $lista_datos]);
		$ch = curl_init('http://129.146.151.214:8080/devorion/back-end/verificador/notifica/correo.php');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Content-Length: ' . strlen($payload)
		]);

		// Respuesta del envio
		$response = curl_exec($ch);
		curl_close($ch);
		echo $response;
	}

	if (isset($_POST['update_datos'])) {
		$datosActualizar = $_POST['update_datos'];
	
		if (!empty($datosActualizar)) {
			$valorTotal = 0;
            $pedido = "";

			foreach ($datosActualizar as $dato) {
				$id_cons = $dato['id_cons'];
				$codigoArticulo = $dato['codigoArticulo'];
				$descripcionArticulo = $dato['descripcionArticulo'];
				$cantidad = $dato['cantidad'];
				$lote = $dato['lote'];
				$bloqueo = $dato['bloqueo'];
	
				
				$query = "UPDATE `xipveripedidos` SET 
						  BLOQUEOS = '$bloqueo',
						  ESTADO = 200 
						  WHERE
						  ID_CONS = '$id_cons'
						  AND CODIGO_ARTICULO = '$codigoArticulo' 
						  AND DESCRIPCION_ARTICULO = '$descripcionArticulo'
						  AND CANTIDAD = $cantidad";

				$result = $mysqli->query($query);
			
				$select = mysqli_query($mysqli, "SELECT NRO_PEDIDO_CTE, VR_UNITARIO FROM `xipveripedidos` WHERE ID_CONS = $id_cons");
				$dato_valor = mysqli_fetch_array($select);
				$valorTotal = $valorTotal+$dato_valor["VR_UNITARIO"]; 
				$pedido = $dato_valor["NRO_PEDIDO_CTE"];


				if (!$result) {
					echo "Error al actualizar: " . $mysqli->error;
				} else {
					echo "Registro actualizado con éxito<br>";
				}
			}
				
			$updateValor = mysqli_query($mysqli, "UPDATE xipveripedidos SET VALOR_ASEGURADO='$valorTotal' WHERE NRO_PEDIDO_CTE = '$pedido'");
			echo json_encode(['mensaje' => 'Datos actualizados con éxito']);
		} else {
	
			echo json_encode(['mensaje' => 'No se recibieron datos']);
		}
	}

	if (isset($_POST['update_date'])){
		$updateData = $_POST['update_date'];

			if(!empty($updateData)){
				$fecha = $updateData['fecha'];
				$hora = $updateData['hora'];
				$codigo_cliente = $updateData['codigo_cliente'];
				$pedido = $updateData['pedido'];
				$nombre_destinatario = $updateData['nombre_destinatario'];
				$fecha_pedido = $updateData['fecha_pedido'];

				$query = "UPDATE `xipveripedidos` SET  
						FECHA_CITA = '$fecha',
						HORA_CITA = '$hora',
						ESTADO = '1000',
						CITA = 'SI'
						WHERE
						CODIGO_CLIENTE = '$codigo_cliente'
						AND NRO_PEDIDO_CTE = '$pedido' 
						AND NOMBRE_DESTINATARIO = '$nombre_destinatario'
						AND FECHA_PEDIDO = '$fecha_pedido'
						";

				$result = $mysqli->query($query);
				echo json_encode(['status' => $result ? 'success' : 'error']);
			}else{
				echo json_encode(['mensaje' => 'No se recibieron datos']);
			}
	}

	if (isset($_POST['update_status'])){
		$updateStatus = $_POST['update_status'];

			if(!empty($updateStatus)){
				$codigo_cliente = $updateStatus['codigo_cliente'];
				$pedido = $updateStatus['pedido'];
				$nombre_destinatario = $updateStatus['nombre_destinatario'];
				$fecha_pedido = $updateStatus['fecha_pedido'];

				$query = "UPDATE `xipveripedidos` SET
						ESTADO = '1000'
						WHERE 
						CODIGO_CLIENTE = '$codigo_cliente'
						AND NRO_PEDIDO_CTE = '$pedido'
						AND NOMBRE_DESTINATARIO = '$nombre_destinatario'
						AND FECHA_PEDIDO = '$fecha_pedido'
						";

				$result = $mysqli->query($query);

				if ($result) {
					echo json_encode(['mensaje' => 'Actualización exitosa']);
				} else {
					echo json_encode(['mensaje' => 'Error en la actualización: ' . $mysqli->error]);
				}

			}else{
				  echo json_encode(['mensaje' => 'No se recibieron todos los datos necesarios']);
			}
	}

	if( isset($_POST['updateAllDate'])){
		$updateAllDate = $_POST['updateAllDate'];

		if(!empty($updateAllDate)){
			foreach($updateAllDate as $pedido){
			$fecha = $pedido['fecha'];
			$hora = $pedido['hora'];
			$codigo_cliente = $pedido['codigo_cliente'];
			$pedido_id = $pedido['pedido'];
			$nombre_destinatario = $pedido['nombre_destinatario'];
			$fecha_pedido = $pedido['fecha_pedido'];

			$query = "UPDATE `xipveripedidos` SET  
			FECHA_CITA = '$fecha',
			HORA_CITA = '$hora',
			ESTADO = '1000',
			CITA = 'SI'
			WHERE
			CODIGO_CLIENTE = '$codigo_cliente'
			AND NRO_PEDIDO_CTE = '$pedido_id' 
			AND NOMBRE_DESTINATARIO = '$nombre_destinatario'
			AND FECHA_PEDIDO = '$fecha_pedido'
			";
	
			$result = $mysqli->query($query);
			}

			if ($result) {
				echo json_encode(['mensaje' => 'Actualización exitosa']);
			} else {
				echo json_encode(['mensaje' => 'Error en la actualización: ' . $mysqli->error]);
			}
		}else{
			echo json_encode(['mensaje' => 'No se recibieron todos los datos necesarios']);
		}
	}

	if( isset($_POST['updateAllStatus'])){
		$updateAllStatus = $_POST['updateAllStatus'];

		if(!empty($updateAllStatus)){
			foreach($updateAllStatus as $pedido){
				$codigo_cliente = $pedido['codigo_cliente'];
				$pedido_id = $pedido['pedido'];
				$nombre_destinatario = $pedido['nombre_destinatario'];
				$fecha_pedido = $pedido['fecha_pedido'];
				
				$query = "UPDATE `xipveripedidos` SET  
				ESTADO = '1000'
				WHERE
				CODIGO_CLIENTE = '$codigo_cliente'
				AND NRO_PEDIDO_CTE = '$pedido_id' 
				AND NOMBRE_DESTINATARIO = '$nombre_destinatario'
				AND FECHA_PEDIDO = '$fecha_pedido'
				";

				$result = $mysqli->query($query);
			}

			if ($result) {
				echo json_encode(['mensaje' => 'Actualización exitosa']);
			} else {
				echo json_encode(['mensaje' => 'Error en la actualización: ' . $mysqli->error]);
			}
		}else{
			echo json_encode(['mensaje' => 'No se recibieron todos los datos necesarios']);
		}
	}
	if( isset($_POST['deleteAllStatus'])){
		$updateAllStatus = $_POST['deleteAllStatus'];

		if(!empty($updateAllStatus)){
			foreach($updateAllStatus as $pedido){
				$codigo_cliente = $pedido['codigo_cliente'];
				$pedido_id = $pedido['pedido'];
				
				$query = "DELETE FROM `xipveripedidos` WHERE CODIGO_CLIENTE = '$codigo_cliente' AND NRO_PEDIDO_CTE = '$pedido_id'";

				$result = $mysqli->query($query);
			}

			if ($result) {
				echo json_encode(['mensaje' => 'Actualización exitosa']);
			} else {
				echo json_encode(['mensaje' => 'Error en la actualización: ' . $mysqli->error]);
			}
		}else{
			echo json_encode(['mensaje' => 'No se recibieron todos los datos necesarios']);
		}
	}
}