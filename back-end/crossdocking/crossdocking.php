<?php
ini_set('display_errors', 1);
session_start();
$fecha_actual = date('Y-m-d H:i:s');
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
include('../../config/funciones.php');

 $metodo = $_SERVER['REQUEST_METHOD'];
//session_start();
$fecha_proceso = date("Y-m-d H:i:s");
$user = $_SESSION['username'];
require __DIR__ . '/../../vendor/autoload.php';

	use PhpOffice\PhpSpreadsheet\IOFactory;
	
function veri_pedido_bulto($mysqli, $cod_pedido)
{
    $sql = "SELECT * FROM bultos_pedido_cab WHERE cod_pedido = '$cod_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

function consul_cont_cajas($mysqli, $cod_pedido)
{
    $sql = "SELECT
                bultos_pedido_cab.`cod_pedido`,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'S' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as S,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'F' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as F,
                (SELECT COUNT(bultos_pedido_lin.`num_bulto`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.caja = 'E' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as E,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '6' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex6,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '15' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex15,
                (SELECT COUNT(bultos_pedido_lin.`Columna 10`) FROM `bultos_pedido_lin` WHERE bultos_pedido_lin.`Columna 10` = '30' AND bultos_pedido_cab.`cod_pedido` = bultos_pedido_lin.cod_pedido) as ecoflex30
            FROM bultos_pedido_cab
            WHERE bultos_pedido_cab.cod_pedido = '$cod_pedido'";
    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}



if ($metodo == 'GET') {
	
	if(isset($_GET['listar_pedidos_general'])){
		
		$estado = $_GET['estadoF'] ?? '';
    $fechaInicial = $_GET['fechaInicial'] ?? '';
    $fechaFinal = $_GET['fechaFinal'] ?? '';
	    $pedido = $_GET['pedidoF'] ?? '';
		

    $where = "WHERE 1=1";

    if (!empty($estado)) {
        $where .= " AND p.estado = '" . $mysqli->real_escape_string($estado) . "'";
    }
	if (!empty($pedido)) {
        $where .= " AND p.doc_comer LIKE '%" . $mysqli->real_escape_string($pedido) . "%'";
    }


    if (!empty($fechaInicial) && !empty($fechaFinal)) {
        $where .= " AND DATE(p.fe_creac) BETWEEN '" . $mysqli->real_escape_string($fechaInicial) . "' AND '" . $mysqli->real_escape_string($fechaFinal) . "'";
    }

     $sql = "
        SELECT p.doc_comer, p.remesa, p.fe_creac, p.cliente, p.direccion, p.ciudad_destino,
               (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 2) as frio,
               (SELECT COUNT(*) FROM bultos_crossdocking WHERE pedido = p.doc_comer AND id_volumetria = 1) as seco,
               p.estado, p.agencia
        FROM pedidos_crossdocking p
        $where
        ORDER BY p.fe_creac DESC
    ";

    $result = $mysqli->query($sql);

    $pedidos = [];
    while ($row = $result->fetch_assoc()) {
        $pedidos[] = $row;
    }

    echo json_encode($pedidos);
	}
    if (isset($_GET['pedido_impreso'])) {

        // Actualizar estado del pedido
    $nuevo_estado = 'FINALIZADO SIN IMPRESIÓN';

    $stmt = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = ? WHERE doc_comer  = ?");
    $stmt->bind_param("ss", $nuevo_estado, $_GET['pedido_impreso']);
	registrarTrackingEstado($mysqli, $_GET['pedido_impreso'], $user, $nuevo_estado);

		if ($stmt->execute()) {
			$stmt->close();
			 $estado = 200;
			
		} else {
			$stmt->close();
			 $estado = 400;
			
		}
		$json[] = array(
           
            'estado' => $estado
        );

        echo json_encode($json);
    }
	if (isset($_GET['pedido'])) {
		$numero_pedido = $_GET['pedido'];
        // Obtener el tipo de servicio del pedido
		$stmt_tipo = $mysqli->prepare("SELECT tipo_servicio FROM pedidos_crossdocking WHERE doc_comer = ?");
		$stmt_tipo->bind_param('s', $numero_pedido);
		$stmt_tipo->execute();
		$result_tipo = $stmt_tipo->get_result();

		if ($result_tipo && $tipo = $result_tipo->fetch_assoc()) {
			$nuevo_estado = ($tipo['tipo_servicio'] === 'DEDICADO') ? 'PENDIENTE POR DESPACHAR' : 'ETIQUETAS IMPRESAS';
			registrarTrackingEstado($mysqli, $numero_pedido, $user, $nuevo_estado);
			// Actualizar estado del pedido según tipo de servicio
			$stmt_estado = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = ? WHERE doc_comer = ?");
			$stmt_estado->bind_param('ss', $nuevo_estado, $numero_pedido);
			if ($stmt_estado->execute()) {
			$stmt_estado->close();
			 $estado = 200;
			
			} else {
				$stmt_estado->close();
				 $estado = 400;
				
			}
		}

		
		$json[] = array(
           
            'estado' => $estado
        );

        echo json_encode($json);
    }
    if(isset($_GET['estado'])){
		
		// Consulta SQL con el filtro de estado
$sql = "SELECT 
            fe_creac, corte, hora, doc_comer, remesa, cedi, division, clase, documento,
            no_ped_cliente, ship_to, cliente, direccion, ciudad_destino, zona, agencia,
            picking, unidades, total_vd, peso_aprox_kg, cajas_aprox, pallets_aprox,
            canal,estado, (select count(*) from bultos_crossdocking where pedido = doc_comer and id_volumetria = 1) seco, 
			(select count(*) from bultos_crossdocking where pedido = doc_comer and id_volumetria = 2) frio, tipo_servicio
        FROM pedidos_crossdocking
        WHERE estado = '".$_GET['estado']."'";

		$query_ped = $mysqli->query($sql);

		$json = array();

		while ($data = mysqli_fetch_array($query_ped)) {
			$json[] = array(
				'fe_creac'         => $data['fe_creac'],
				'corte'            => $data['corte'],
				'hora'             => $data['hora'],
				'doc_comer'        => $data['doc_comer'],
				'cedi'             => $data['cedi'],
				'division'         => $data['division'],
				'clase'            => $data['clase'],
				'documento'        => $data['documento'],
				'no_ped_cliente'   => $data['no_ped_cliente'],
				'ship_to'          => $data['ship_to'],
				'cliente'          => $data['cliente'],
				'direccion'        => $data['direccion'],
				'ciudad_destino'   => $data['ciudad_destino'],
				'zona'             => $data['zona'],
				'picking'          => $data['picking'],
				'unidades'         => $data['unidades'],
				'total_vd'         => $data['total_vd'],
				'peso_aprox_kg'    => $data['peso_aprox_kg'],
				'cajas_aprox'      => $data['cajas_aprox'],
				'pallets_aprox'    => $data['pallets_aprox'],
				'canal'            => $data['canal'],
				'estado'           => $data['estado'],
				'remesa'           => $data['remesa'],
				'seco'           => $data['seco'],
				'frio'           => $data['frio'],
				'tipo_servicio'           => $data['tipo_servicio'],
				'agencia'           => $data['agencia'],
			);
		}

		$jsonstring = json_encode($json, JSON_UNESCAPED_UNICODE);
		echo $jsonstring;

		
	}
}

if ($metodo == 'POST') {
	
	if(isset($_POST['tipo'])){
		
		$tipo = $_POST['tipo'] ?? '';

		$id_volumetria = $_POST['tipo'];
		

		$query = "SELECT id, descripcion FROM cajas_volumetria WHERE id_volumetria = ?";
		$stmt = $mysqli->prepare($query);
		$stmt->bind_param("i", $id_volumetria);
		$stmt->execute();
		$result = $stmt->get_result();

		$cajas = [];
		while ($row = $result->fetch_assoc()) {
			
			 $cajas[] = [
				'id' => $row['id'],
				'descripcion' => $row['descripcion']
			];
		}

		$stmt->close();
		

		echo json_encode(['cajas' => $cajas]);
	}
	
	if(isset($_POST['trasladar_todos_paqueteo'])){
		
		  $sql = "SELECT doc_comer FROM pedidos_crossdocking 
            WHERE estado = 'ETIQUETAS IMPRESAS' AND tipo_servicio = 'PAQUETEO'";
			$result = $mysqli->query($sql);

			if ($result->num_rows === 0) {
				echo json_encode(['success' => false, 'message' => 'No hay pedidos PAQUETEO con estado ETIQUETAS IMPRESAS.']);
				exit;
			}

			$total_pedidos = 0;

			while ($pedido = $result->fetch_assoc()) {
				$numero_pedido = $pedido['doc_comer'];

				// 2️⃣ Marcar todos los bultos del pedido como trasladados si aún no están trasladados
				$stmt_update_bultos = $mysqli->prepare("
					UPDATE bultos_crossdocking 
					SET trasladado = 1 
					WHERE pedido = ? AND trasladado = 0
				");
				$stmt_update_bultos->bind_param('s', $numero_pedido);
				$stmt_update_bultos->execute();

				// 3️⃣ Actualizar estado del pedido a TRASLADO A CEDI
				$stmt_estado = $mysqli->prepare("
					UPDATE pedidos_crossdocking 
					SET estado = 'TRASLADO A CEDI' 
					WHERE doc_comer = ?
				");
				$stmt_estado->bind_param('s', $numero_pedido);
				$stmt_estado->execute();

				// 4️⃣ Registrar tracking
				registrarTrackingEstado($mysqli, $numero_pedido, $user, 'TRASLADO A CEDI');

				$total_pedidos++;
			}

			echo json_encode([
				'success' => true,
				'message' => "Se trasladaron $total_pedidos pedidos correctamente."
			]);

	}
	if(isset($_POST['codigo_bulto_r'])){
		
		 $codigo_bulto = $_POST['codigo_bulto_r'] ?? '';

			if (empty($codigo_bulto)) {
				echo json_encode(['success' => false, 'message' => 'Código de bulto no proporcionado.']);
				exit;
			}

			// Validar que exista y traer pedido + trasladado + recepcionado
			$stmt = $mysqli->prepare("
				SELECT b.pedido, b.trasladado, b.recepcionado, p.estado
				FROM bultos_crossdocking b
				INNER JOIN pedidos_crossdocking p ON b.pedido = p.doc_comer
				WHERE b.id = ?
			");
			$stmt->bind_param('s', $codigo_bulto);
			$stmt->execute();
			$result = $stmt->get_result();

			if ($result->num_rows === 0) {
				echo json_encode(['success' => false, 'message' => 'El bulto no existe.']);
				exit;
			}

			$bulto = $result->fetch_assoc();

			// Validaciones:
			if ($bulto['trasladado'] != 1) {
				echo json_encode(['success' => false, 'message' => 'El bulto aún no ha sido trasladado al CEDI.']);
				exit;
			}

			if ($bulto['recepcionado'] == 1) {
				echo json_encode(['success' => false, 'message' => 'El bulto ya fue recepcionado.']);
				exit;
			}

			if ($bulto['estado'] != 'TRASLADO A CEDI') {
				echo json_encode(['success' => false, 'message' => 'El pedido no está en estado TRASLADO A CEDI.']);
				exit;
			}

			$pedido = $bulto['pedido'];

			// Marcar el bulto como recepcionado
			$stmt_update = $mysqli->prepare("UPDATE bultos_crossdocking SET recepcionado = 1 WHERE id = ?");
			$stmt_update->bind_param('s', $codigo_bulto);
			$stmt_update->execute();

			// Verificar si todos los bultos de ese pedido están recepcionados
			$sql_pendientes = "SELECT COUNT(*) as pendientes FROM bultos_crossdocking WHERE pedido = ? AND recepcionado = 0";
			$stmt_pend = $mysqli->prepare($sql_pendientes);
			$stmt_pend->bind_param('s', $pedido);
			$stmt_pend->execute();
			$result_pend = $stmt_pend->get_result();
			$row_pend = $result_pend->fetch_assoc();

			$mensaje_adicional = '';

			if ($row_pend['pendientes'] == 0) {
				// Cambiar estado del pedido
				$stmt_estado = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = 'PENDIENTE POR DESPACHAR' WHERE doc_comer = ?");
				$stmt_estado->bind_param('s', $pedido);
				$stmt_estado->execute();

				// Tracking
				registrarTrackingEstado($mysqli, $pedido, $user, 'PENDIENTE POR DESPACHAR');

				$mensaje_adicional = ' ✅ Todos los bultos recepcionados. Pedido completado.';
			}

			echo json_encode([
				'success' => true,
				'message' => "Bulto $codigo_bulto recepcionado correctamente." . $mensaje_adicional
			]);
	}
	
	if(isset($_POST['recepcionar_todos'])){
		 $sql = "SELECT doc_comer FROM pedidos_crossdocking 
            WHERE estado = 'TRASLADO A CEDI'";
		$result = $mysqli->query($sql);

		if ($result->num_rows === 0) {
			echo json_encode(['success' => false, 'message' => 'No hay pedidos en estado TRASLADO A CEDI.']);
			exit;
		}

		$total_pedidos = 0;

		while ($pedido = $result->fetch_assoc()) {
			$numero_pedido = $pedido['doc_comer'];

			// Marcar todos los bultos como recepcionados si no lo están
			$stmt_update_bultos = $mysqli->prepare("
				UPDATE bultos_crossdocking 
				SET recepcionado = 1 
				WHERE pedido = ? AND recepcionado = 0
			");
			$stmt_update_bultos->bind_param('s', $numero_pedido);
			$stmt_update_bultos->execute();

			// Actualizar estado del pedido
			$stmt_estado = $mysqli->prepare("
				UPDATE pedidos_crossdocking 
				SET estado = 'PENDIENTE POR DESPACHAR' 
				WHERE doc_comer = ?
			");
			$stmt_estado->bind_param('s', $numero_pedido);
			$stmt_estado->execute();

			// Tracking
			registrarTrackingEstado($mysqli, $numero_pedido, $user, 'PENDIENTE POR DESPACHAR');

			$total_pedidos++;
		}

		echo json_encode([
			'success' => true,
			'message' => "Se recepcionaron $total_pedidos pedidos correctamente."
		]);
	}

	    if (isset($_POST['fe_creac']) && isset($_POST['doc_comer'])) {
        // Validación y casteo de tipos
        $fe_creac = $_POST['fe_creac']; // date
        $corte = intval($_POST['corte'] ?? 0); // int
        $hora = $_POST['hora'] ?? ''; // string
        $doc_comer = $_POST['doc_comer']; // string
        $cedi = $_POST['cedi'] ?? ''; // string
        $division = $_POST['division'] ?? ''; // string
        $clase = $_POST['clase'] ?? ''; // string
        $no_ped_cliente = $_POST['no_ped_cliente'] ?? ''; // string
        $ship_to = $_POST['ship_to'] ?? ''; // string
        $cliente = $_POST['cliente'] ?? ''; // string
        $direccion = $_POST['direccion'] ?? ''; // string
        $ciudad_destino = $_POST['ciudad_destino'] ?? ''; // string
        $zona = $_POST['zona'] ?? ''; // string
        $picking = $_POST['picking'] ?? ''; // string
        $unidades = intval($_POST['unidades'] ?? 0); // int
        $total_vd = str_replace(['$', ',', ' '], '', $_POST['total_vd'] ?? '0'); // float/string, limpia formato
        $peso_aprox_kg = floatval($_POST['peso_aprox_kg'] ?? 0); // float
        $cajas_aprox = intval($_POST['cajas_aprox'] ?? 0); // int
        $pallets_aprox = floatval($_POST['pallets_aprox'] ?? 0); // float
        $canal = $_POST['canal'] ?? ''; // string
        $codigo_division = $_POST['codigo_division'] ?? ''; // string

        // Verifica si existe
        $check = $mysqli->query("SELECT 1 FROM pedidos_crossdocking WHERE doc_comer = '$doc_comer'");
        if ($check->num_rows === 0) {
            $query = "INSERT INTO pedidos_crossdocking (
                fe_creac, corte, hora, doc_comer, cedi, division, clase,
                no_ped_cliente, ship_to, cliente, direccion, ciudad_destino, zona,
                picking, unidades, total_vd, peso_aprox_kg, cajas_aprox, pallets_aprox,
                canal, codigo_division
            ) VALUES (
                '$fe_creac', '$corte', '$hora', '$doc_comer', '$cedi', '$division', '$clase',
                '$no_ped_cliente', '$ship_to', '$cliente', '$direccion', '$ciudad_destino', '$zona',
                '$picking', '$unidades', '$total_vd', '$peso_aprox_kg', '$cajas_aprox', '$pallets_aprox',
                '$canal', '$codigo_division'
            )";
            registrarTrackingEstado($mysqli, $doc_comer, $user, 'CARGADO');
            if ($mysqli->query($query)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => $mysqli->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Pedido duplicado']);
        }
        exit;
    }

	
	if(isset($_POST['procesar_pedido'])){
		
		$pedido = $_POST['pedido_procesa'] ?? '';
		$estado_actual = $_POST['estado_actual'] ?? '';

		if (empty($pedido) || empty($estado_actual)) {
			echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
			exit;
		}

		// Definir nuevo estado
		$nuevo_estado = '';
		$requiere_api = false;
echo $estado_actual;
exit;
		if ($estado_actual == 'ETIQUETAS IMPRESAS') {
			$nuevo_estado = 'TRASLADO A CEDI';
		} elseif ($estado_actual == 'TRASLADO A CEDI') {
			$nuevo_estado = 'PENDIENTE POR DESPACHAR';
		} elseif ($estado_actual == 'PENDIENTE POR DESPACHAR') {
			$nuevo_estado = 'DESPACHADO';
			$requiere_api = true;
		} else {
			echo json_encode(['success' => false, 'message' => 'El estado actual no permite avanzar.']);
			exit;
		}

		// 1️⃣ Actualizar estado en la tabla
		$stmt_update = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = ? WHERE doc_comer = ?");
		$stmt_update->bind_param('ss', $nuevo_estado, $pedido);
		//$stmt_update->execute();

		// 2️⃣ Registrar tracking
		//registrarTrackingEstado($mysqli, $pedido, $user, $nuevo_estado);

		// 3️⃣ Si requiere integración con API de transporte
		if ($requiere_api) {
			

			
									
				// Consultar info del pedido
				$stmt = $mysqli->prepare("
					SELECT ship_to AS cod_cliente, cliente AS nom_cliente, '3200000000' AS tel_cliente, 
						   'cliente@correo.com' AS email_cliente, concat( direccion , ',',ciudad_destino,',',zona) AS dir_cliente,
						   doc_comer AS ped_cliente, ship_to AS persona_ref, '3200000000' AS telefono_ref,
						   cedi AS detalles, 'EXPPHAREX' AS usuario_reg, '1' guia, tipo_servicio,
							(select count(*) from bultos_crossdocking where pedido = doc_comer and id_volumetria = 1) seco, 
			(select count(*) from bultos_crossdocking where pedido = doc_comer and id_volumetria = 2) frio, (select count(*) from bultos_crossdocking where pedido = doc_comer) total
					FROM pedidos_crossdocking
					WHERE doc_comer = ?
				");
				$stmt->bind_param('s', $pedido);
				$stmt->execute();
				$pedidoResult = $stmt->get_result()->fetch_assoc();
				if($pedidoResult['tipo_servicio']=='DEDICADO'){
				
					//integrarLogitrack($pedidoResult);
					
				}else{
					
					//integrarLandfast($pedidoResult);
					
				}
				
				$update = $mysqli->prepare("
                UPDATE pedidos_crossdocking 
                SET estado = 'DESPACHADO'
                WHERE doc_comer = ?
            ");
			
            $update->bind_param('s', $pedido);
            $update->execute();
			registrarTrackingEstado($mysqli, $pedido, $user, 'DESPACHADO');
			

			

			// Si todo ok:
			echo json_encode(['success' => true, 'message' => "Estado actualizado a DESPACHADO y la guía fue creada correctamente."]);
			exit;
		}

		echo json_encode(['success' => true, 'message' => "Estado actualizado a $nuevo_estado."]);
	   
		
	}
	
	if(isset($_POST['codigo_bulto_t'])){
		
		 $codigo_bulto = $_POST['codigo_bulto_t'] ?? '';
		 if (empty($codigo_bulto)) {
			echo json_encode(['success' => false, 'message' => 'Código de bulto no proporcionado.']);
			exit;
		}

		// 1️⃣ Validar si existe, obtener pedido, trasladado y tipo de servicio
		$stmt = $mysqli->prepare("
			SELECT b.pedido, b.trasladado, p.tipo_servicio 
			FROM bultos_crossdocking b 
			INNER JOIN pedidos_crossdocking p ON b.pedido = p.doc_comer 
			WHERE b.id = ?
		");
		$stmt->bind_param('s', $codigo_bulto);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows === 0) {
			echo json_encode(['success' => false, 'message' => 'El bulto no existe.']);
			exit;
		}

		$bulto = $result->fetch_assoc();

		// 🔥 Validar tipo de servicio
		if ($bulto['tipo_servicio'] !== 'PAQUETEO') {
			echo json_encode(['success' => false, 'message' => 'Este bulto pertenece a un pedido tipo DEDICADO. No se puede trasladar por esta opción.']);
			exit;
		}

		if ($bulto['trasladado'] == 1) {
			echo json_encode(['success' => false, 'message' => 'El bulto ya fue trasladado previamente.']);
			exit;
		}

		$pedido = $bulto['pedido'];

		// 2️⃣ Marcar el bulto como trasladado
		$stmt_update = $mysqli->prepare("UPDATE bultos_crossdocking SET trasladado = 1 WHERE id = ?");
		$stmt_update->bind_param('s', $codigo_bulto);
		$stmt_update->execute();

		// 3️⃣ Verificar si quedan bultos pendientes por trasladar
		$sql_pendientes = "SELECT COUNT(*) as pendientes FROM bultos_crossdocking WHERE pedido = ? AND trasladado = 0";
		$stmt_pend = $mysqli->prepare($sql_pendientes);
		$stmt_pend->bind_param('s', $pedido);
		$stmt_pend->execute();
		$result_pend = $stmt_pend->get_result();
		$row_pend = $result_pend->fetch_assoc();

		$mensaje_adicional = '';

		// 4️⃣ Si todos trasladados, actualizar estado
		if ($row_pend['pendientes'] == 0) {
			$stmt_estado = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = 'TRASLADO A CEDI' WHERE doc_comer = ?");
			$stmt_estado->bind_param('s', $pedido);
			$stmt_estado->execute();

			// Registrar tracking
			registrarTrackingEstado($mysqli, $pedido, $user, 'TRASLADO A CEDI');

			$mensaje_adicional = ' ✅ Todos los bultos trasladados. Pedido completado.';
		}

		echo json_encode([
			'success' => true,
			'message' => "Bulto $codigo_bulto trasladado correctamente." . $mensaje_adicional
		]);


		
	}
	
	if(isset($_POST['codigo_bulto'])){
		
		
		// 🔥 Recibir el código por POST tradicional
		 $codigo_bulto = $_POST['codigo_bulto'] ?? '';

		if (empty($codigo_bulto)) {
			echo json_encode(['success' => false, 'message' => 'Código de bulto no recibido']);
			exit;
		}

		// Buscar bulto
		$stmt = $mysqli->prepare("
			SELECT b.id, b.pedido, p.estado, c.descripcion, b.id_volumetria, b.confirmado, p.cliente, p.direccion, (select dato_correcto from datos_dane d WHERE d.dato_recibido COLLATE utf8mb4_spanish_ci = p.ciudad_destino COLLATE utf8mb4_spanish_ci
  ) ciudad_dane, p.zona, (SELECT MAX(RUTA) FROM zonas_transporte z WHERE z.direccion = p.direccion) ruta, p.codigo_division, p.total_vd, p.fe_creac, p.agencia
			FROM bultos_crossdocking b
			INNER JOIN pedidos_crossdocking p ON b.pedido = p.doc_comer
			INNER JOIN cajas_volumetria c ON b.id_caja = c.id
			WHERE b.id = ?
		");
		$stmt->bind_param('s', $codigo_bulto);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows === 0) {
			echo json_encode(['success' => false, 'message' => 'Bulto no encontrado']);
			exit;
		}

		$row = $result->fetch_assoc();

		// Validar que el pedido no esté despachado
		if ($row['estado'] === 'DESPACHADO') {
			echo json_encode(['success' => false, 'message' => 'Este pedido ya fue despachado']);
			exit;
		}

		// Validar que el bulto no esté ya confirmado
		if ($row['confirmado'] == 1) {
			echo json_encode(['success' => false, 'message' => 'Este bulto ya fue confirmado previamente']);
			exit;
		}

		//  Actualizar el bulto como confirmado
		$update = $mysqli->prepare("UPDATE bultos_crossdocking SET confirmado = 1 WHERE id = ?");
		$update->bind_param('s', $codigo_bulto);
		$update->execute();
		
		 

		//  Verificar si ya todos los bultos del pedido están confirmados
		$stmtTotal = $mysqli->prepare("SELECT COUNT(*) as total FROM bultos_crossdocking WHERE pedido = ?");
		$stmtTotal->bind_param('s', $row['pedido']);
		$stmtTotal->execute();
		$resTotal = $stmtTotal->get_result()->fetch_assoc()['total'];

		$stmtConfirmados = $mysqli->prepare("SELECT COUNT(*) as confirmados FROM bultos_crossdocking WHERE pedido = ? AND confirmado = 1");
		$stmtConfirmados->bind_param('s', $row['pedido']);
		$stmtConfirmados->execute();
		$resConfirmados = $stmtConfirmados->get_result()->fetch_assoc()['confirmados'];

		$pedido_completado = ($resConfirmados == $resTotal);
		
		$cod_pedido = $row['pedido'];
		$cod_cliente = $row['cliente'];
		$agencia = $row['agencia'];
		$direccion = $row['direccion'];
		$bodega = 'P001';
		$division = $row['codigo_division'];
		$poblacion = $row['ciudad_dane'];
		$importe = $row['total_vd'];
		$importe = str_replace(['$', '.', ','], '', $importe);
		$fec_pedido = $row['fe_creac'];
		$ruta = $row['ruta'];
		$obs = "";
		$caja = $row['descripcion'];
		
		
		
		
		
		$veri_pedido_bulto = veri_pedido_bulto($mysqli, $cod_pedido);
            if (!empty($veri_pedido_bulto)) {
                $sql1 = "UPDATE `bultos_pedido_cab` SET `cajas_fisica`='$resConfirmados', `fecha_lectura`='$fecha_actual' WHERE `cod_pedido`='$cod_pedido'";

                $result2 = $mysqli->query($sql1);
            } else {
				  $sql1 = "INSERT INTO `bultos_pedido_cab`(`id_cons`, `cod_pedido`, `remesa`, `cliente`, `agencia`, `direccion`, `bodega`,`fecha_lectura`,`cajas_sistema`, `cajas_fisica`,`confirmacion_pedido`, `division`, `poblacion`, `importe`, `fecha_pedido`, `observaciones`, `valor_declarado`, `observacion_cierre`) 
                                                VALUES (null,'$cod_pedido','$cod_pedido','$cod_cliente','$agencia', '$direccion', '$bodega', '$fecha_actual','$resTotal','1','lectura','$division','$poblacion','$importe','$fec_pedido','$obs', '$importe', '$ruta')";
                $result2 = $mysqli->query($sql1);
            }
			
			if ($row['id_volumetria'] == 2) {
                 $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$codigo_bulto','$codigo_bulto','E','E','$username','$fecha_actual','$caja')";
            } else {
                $sql = "INSERT INTO `bultos_pedido_lin`(`id_cons`, `cod_pedido`, `agencia`, `cod_bulto`, `num_bulto`, `tipo`, `caja`, `username`, `fecha_lectura`, `Columna 10`) 
                                          VALUES (null,'$cod_pedido','$agencia','$codigo_bulto','$codigo_bulto','E','S','$username','$fecha_actual','')";
            }
			 $result5 = $mysqli->query($sql);
			

		echo json_encode([
			'success' => true,
			'message' => 'Bulto confirmado correctamente',
			'pedido_completado' => $pedido_completado,
			'pedido' => $row['pedido']
		]);
		exit;
	}
	
	if (isset($_POST['despachar_todos'])) {

    $sql = "SELECT p.doc_comer 
            FROM pedidos_crossdocking p
            WHERE p.estado = 'PENDIENTE POR DESPACHAR'";
    
    $result = $mysqli->query($sql);

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No hay pedidos listos para despachar.']);
        exit;
    }

    $pedidosExitosos = 0;
    $pedidosFallidos = 0;

    while ($row = $result->fetch_assoc()) {
        $pedido = $row['doc_comer'];

        // Consultar info del pedido
        $stmt = $mysqli->prepare("
            SELECT ship_to AS cod_cliente, cliente AS nom_cliente, '3200000000' AS tel_cliente, 
                   'cliente@correo.com' AS email_cliente, concat( direccion , ',',ciudad_destino,',',zona) AS dir_cliente,
                   doc_comer AS ped_cliente, ship_to AS persona_ref, '3200000000' AS telefono_ref,
                   cedi AS detalles, 'sistema' AS usuario_reg, '1' guia
            FROM pedidos_crossdocking
            WHERE doc_comer = ?
        ");
        $stmt->bind_param('s', $pedido);
        $stmt->execute();
        $pedidoResult = $stmt->get_result()->fetch_assoc();

        // Convertir a x-www-form-urlencoded
        $postFields = http_build_query($pedidoResult);
		$ch = curl_init('https://logitrack.systemsolutions.com.co/back-end/guias.php');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

        $response = curl_exec($ch);
		
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpcode != 200 || !empty($curlError)) {
            $errorMensaje = !empty($curlError) ? $curlError : "Error API HTTP $httpcode";

            $insertError = $mysqli->prepare("
                INSERT INTO errores_despacho_crossdocking (pedido, error_mensaje, estado)
                VALUES (?, ?, 'FALLO')
            ");
            $insertError->bind_param('ss', $pedido, $errorMensaje);
            $insertError->execute();

            $pedidosFallidos++;
        } else {
            $update = $mysqli->prepare("
                UPDATE pedidos_crossdocking 
                SET estado = 'DESPACHADO'
                WHERE doc_comer = ?
            ");
			
            $update->bind_param('s', $pedido);
            $update->execute();
			registrarTrackingEstado($mysqli, $pedido, $user, 'DESPACHADO');
            $pedidosExitosos++;
        }
    }

    echo json_encode([
        'success' => true,
        'message' => "Proceso terminado: {$pedidosExitosos} pedidos despachados, {$pedidosFallidos} errores registrados."
    ]);
}

if(isset($_POST['pedido_transporte'])){
		
		

		// 🔥 Recibir el pedido por POST tradicional
		$pedido = $_POST['pedido_transporte'] ?? '';

		if (empty($pedido)) {
			echo json_encode(['success' => false, 'message' => 'Pedido no recibido']);
			exit;
		}

		// Consultar datos del pedido
		$stmt = $mysqli->prepare("
            SELECT ship_to AS cod_cliente, cliente AS nom_cliente, '3200000000' AS tel_cliente, 
                   'cliente@correo.com' AS email_cliente, concat( direccion , ',',ciudad_destino,',',zona) AS dir_cliente,
                   doc_comer AS ped_cliente, ship_to AS persona_ref, '3200000000' AS telefono_ref,
                   cedi AS detalles, 'sistema' AS usuario_reg, '1' guia, (SELECT RUTA FROM zonas_transporte z WHERE z.direccion = pedidos_crossdocking.direccion) ruta
            FROM pedidos_crossdocking
            WHERE doc_comer = ?
        ");
		$stmt->bind_param('s', $pedido);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($result->num_rows === 0) {
			echo json_encode(['success' => false, 'message' => 'Pedido no encontrado']);
			exit;
		}

		$row = $result->fetch_assoc();

		// Preparar cuerpo para API
		$body = json_encode($row);

		$sql = "UPDATE `bultos_pedido_cab` 
        SET `confirmacion_pedido` = 'cerrado', 
            `fecha_cierre` = '$fecha_actual' 
        WHERE `cod_pedido` = '$pedido'";

		$result = $mysqli->query($sql);
		
		$ruta_pedido = $row['ruta'];
		
		
            $insert_agencia_ruta_lin = "INSERT INTO `bultos_rutas_agencias_pedidos_lin`(`id_cons`, `ruta`, `pedido`, `remesa`, `estado`,`fecha_insert`, `fecha_proceso`) VALUES 
                                                                                       (null,'$ruta_pedido','$pedido','$pedido','0','$fecha_actual','$fecha_actual')";
            $mysqli->query($insert_agencia_ruta_lin);
			
			$datos_calculos = consul_cont_cajas($mysqli, $pedido);

            $S = $datos_calculos[0]['S'];
            $F = $datos_calculos[0]['F'];
            $E = $datos_calculos[0]['E'];
            $ecoflex6 = $datos_calculos[0]['ecoflex6'];
            $ecoflex15 = $datos_calculos[0]['ecoflex15'];
            $ecoflex30 = $datos_calculos[0]['ecoflex30'];


            $insert_calculo = "INSERT INTO `bultos_calcu_cajas`(`id_cons`, `remesa`, `s`, `f`, `e`, `ecoflex6`, `ecoflex15`, `ecoflex30`) VALUES 
                                                                (null,'$pedido','$S','$F','$E','$ecoflex6','$ecoflex15','$ecoflex30')";
            $result2 = $mysqli->query($insert_calculo);

		// Validar si la consulta SQL fue exitosa
		if ($result) {
			// Actualizar estado del pedido
			$update = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = 'DESPACHADO' WHERE doc_comer = ?");
			$update->bind_param('s', $pedido);
			$update->execute();

			// Registrar el tracking
			registrarTrackingEstado($mysqli, $pedido, $user, 'DESPACHADO');

			echo json_encode(['success' => true, 'message' => 'Pedido finalizado exitosamente']);
		} else {
			// Si falla la primera consulta, devolver error
			echo json_encode(['success' => false, 'message' => 'Error al actualizar confirmación del pedido: ' . $mysqli->error]);
		}
	}
	
	if(isset($_POST['bulto'])){
		
		$tipo = $_POST['tipo_v'] ?? '';
		$id_caja = $_POST['id_caja'] ?? '';
		$numero_pedido = $_POST['numero_pedido'] ?? '';
		$numero_guia = $_POST['numero_guia'] ?? '';
		$peso = $_POST['peso'] ?? '';
		$tipo_servicio = $_POST['tipoServicio'] ?? '';


		if (empty($tipo) || empty($id_caja)) {
			echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
			exit;
		}

		$stmt = $mysqli->prepare("INSERT INTO bultos_crossdocking (pedido, guia, division, id_volumetria, id_caja, peso, usuario) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)");

		// Crea variables para todos los valores que vas a insertar
		$division = 1;        // cliente es fijo 1
		$usuario = $user; // usuario es fijo DLOPEZ

		// Ahora haz el bind_param
		$stmt->bind_param('sssiiis', 
			$numero_pedido,   // pedido (i = int)
			$numero_guia,     // guia (i = int)
			$division,         // cliente (s = string, o cambia si es número)
			$tipo,            // id_volumetria (i = int)
			$id_caja,         // id_caja (i = int)
			$peso,            // peso (i = int o d = double si es decimal)
			$usuario          // usuario (s = string)
		);
		// 2️⃣ Actualizar tipo de servicio en el pedido
		if (!empty($tipo_servicio)) {
			$stmt_update = $mysqli->prepare("UPDATE pedidos_crossdocking SET tipo_servicio = ? WHERE doc_comer = ?");
			$stmt_update->bind_param('ss', $tipo_servicio, $numero_pedido);
			$stmt_update->execute();
			$stmt_update->close();
		}
		
		if ($stmt->execute()) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'error' => $stmt->error]);
		}
		
		

		$stmt->close();
		
	}
	
	if(isset($_POST['pedido_servicio'])){
		
	
			$stmt_update = $mysqli->prepare("UPDATE pedidos_crossdocking SET tipo_servicio = ?, agencia = ? WHERE doc_comer = ?");
			$stmt_update->bind_param('sss', $_POST['tipo_servicio_c'], $_POST['agencia'], $_POST['pedido_servicio']);
			
			
		
		
		if ($stmt_update->execute()) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false, 'error' => $stmt_update->error]);
		}
		$stmt_update->close();
	}
	
	if(isset($_POST['numero_pedido_c'])){
		$numero_pedido = $_POST['numero_pedido_c'] ?? '';

		if (empty($numero_pedido)) {
			echo json_encode(['success' => false, 'error' => 'Número de pedido vacío']);
			exit;
		}

		// Consultar el total
		$query = "SELECT COUNT(*) AS total FROM bultos_crossdocking WHERE pedido = ? and division = 1";
		$stmt = $mysqli->prepare($query);
		$stmt->bind_param("s", $numero_pedido);
		$stmt->execute();
		$result = $stmt->get_result();
		$row = $result->fetch_assoc();

		$total = $row['total'] ?? 0;

		$stmt->close();
		

		echo json_encode(['success' => true, 'total' => $total]);
	}
	
    if (isset($_FILES['archivo_excel'])) {
		
	
		$response = ["cargados" => 0, "duplicados" => 0];

	
    

    $archivo = $_FILES['archivo_excel']['tmp_name'];
    $spreadsheet = IOFactory::load($archivo);
    $hoja = $spreadsheet->getActiveSheet();
    $datos = $hoja->toArray(null, true, true, true);

    for ($i = 2; $i <= count($datos); $i++) {
        $fila = $datos[$i];
        $docComer = $mysqli->real_escape_string($fila['D']);
        $check = $mysqli->query("SELECT 1 FROM pedidos_crossdocking WHERE doc_comer = '$docComer'");

        if ($check->num_rows === 0) {
            $query = "INSERT INTO pedidos_crossdocking (
                fe_creac, corte, hora, doc_comer, cedi, division, clase,
                no_ped_cliente, ship_to, cliente, direccion, ciudad_destino, zona,
                picking, unidades, total_vd, peso_aprox_kg, cajas_aprox, pallets_aprox,
                canal, codigo_division
            ) VALUES (
                STR_TO_DATE('{$fila['A']}', '%m/%d/%Y'), '{$fila['B']}', '{$fila['C']}',
                '{$fila['D']}', '{$fila['E']}', '{$fila['F']}', '{$fila['G']}', '{$fila['H']}',
                '{$fila['I']}', '{$fila['J']}', '{$fila['K']}', '{$fila['L']}', '{$fila['M']}',
                '{$fila['N']}', '{$fila['O']}', '{$fila['P']}', '{$fila['Q']}', '{$fila['R']}',
                '{$fila['S']}', '{$fila['T']}', '0101'
            )";
			registrarTrackingEstado($mysqli, $fila['D'], $user, 'CARGADO');

            if ($mysqli->query($query)) {
                $response["cargados"]++;
            }
        } else {
            $response["duplicados"]++;
        }
    }


echo json_encode($response);
    }
	
	
}

if (isset($_POST['registro_cajas_simple'])) {
    $pedido = $_POST['pedido'] ?? '';
    $guia = $_POST['guia'] ?? '';
    $division = 1; // fijo
    $usuario = $_SESSION['username'] ?? '';
    $pesoTotal = floatval($_POST['pesoTotal'] ?? 0);
    $tipoServicio = $_POST['tipoServicio'] ?? '';
    $cajasFrio = intval($_POST['cajasFrio'] ?? 0);
    $cajasSeco = intval($_POST['cajasSeco'] ?? 0);

    if (empty($pedido)) {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        exit;
    }

    $insertados = 0;
    $errores = [];

    // Insertar cajas FRÍO (id_volumetria = 2)
    for ($i = 0; $i < $cajasFrio; $i++) {
        $stmt = $mysqli->prepare("INSERT INTO bultos_crossdocking (pedido, guia, division, id_volumetria, id_caja, peso, usuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $id_volumetria = 2;
        $id_caja = 0;
        $peso = $pesoTotal; // Puedes dividir el peso si lo deseas
        $stmt->bind_param('sssiiis', $pedido, $guia, $division, $id_volumetria, $id_caja, $peso, $usuario);
        if ($stmt->execute()) {
            $insertados++;
        } else {
            $errores[] = $stmt->error;
        }
        $stmt->close();
    }

    // Insertar cajas SECO (id_volumetria = 1)
    for ($i = 0; $i < $cajasSeco; $i++) {
        $stmt = $mysqli->prepare("INSERT INTO bultos_crossdocking (pedido, guia, division, id_volumetria, id_caja, peso, usuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $id_volumetria = 1;
        $id_caja = 0;
        $peso = $pesoTotal; // Puedes dividir el peso si lo deseas
        $stmt->bind_param('sssiiis', $pedido, $guia, $division, $id_volumetria, $id_caja, $peso, $usuario);
        if ($stmt->execute()) {
            $insertados++;
        } else {
            $errores[] = $stmt->error;
        }
        $stmt->close();
    }

   if ($insertados > 0) {
    // Cambiar estado según tipo de servicio
    if (!empty($tipoServicio)) {
        $nuevo_estado = ($tipoServicio === 'DEDICADO') ? 'PENDIENTE POR DESPACHAR' : 'ETIQUETAS IMPRESAS';
        $stmt_estado = $mysqli->prepare("UPDATE pedidos_crossdocking SET estado = ? WHERE doc_comer = ?");
        $stmt_estado->bind_param('ss', $nuevo_estado, $pedido);
        $stmt_estado->execute();
        $stmt_estado->close();
        registrarTrackingEstado($mysqli, $pedido, $usuario, $nuevo_estado);
    }
    echo json_encode(['success' => true, 'insertados' => $insertados, 'errores' => $errores]);
} else {
    echo json_encode(['success' => false, 'message' => implode(', ', $errores)]);
}
exit;
}
