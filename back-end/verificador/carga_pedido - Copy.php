<?php

include '../../config/database.php';

/** Se agrega la libreria PHPExcel */
require_once 'PHPExcel/Classes/PHPExcel.php';

$sql = "SELECT * FROM `xipveripedidos` WHERE ESTADO = 1000 AND BODEGA_ZONA_ORIGEN='P001'";
$result = $mysqli->query($sql);
$resultarray = array();
if($result->num_rows > 0){
	// Se crea el objeto PHPExcel
	$objPHPExcel = new PHPExcel();
	$titulosColumnas = array('CONSECUTIVO','NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO','FECHA_PEDIDO','FECHA_ENTREGA','CODIGO_CLIENTE','NIT_DESTINATARIO','NOMBRE_DESTINATARIO','DIRECCION_DESTINATARIO','TELEFONO_DEST','CIUDAD_DEST','CODIGO_CLIENTE_REEXP','DIRECCION_REEXP','CIUDAD_REEXP','BODEGA_ZONA_ORIGEN','VALOR_ASEGURADO','NOMBRE_DESTINATARIO_REEXP','CODIGO_ARTICULO','DESCRIPCION_ARTICULO','CANTIDAD','PRESENTACION', 'NRO_LOTE','FECHA_VTO','VR_UNITARIO','OBSERVACION','ACONDICIONAR(SN)','DESCRIP_ACONDICIONAMIENTO','DIAS_CADUCIDAD','STATUS', 'BLOQUEOS', 'NRO_ORDEN_COMPRA');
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
	$ci=2;
	foreach ($result as $key){
		$pedido = $key['NRO_PEDIDO_CTE'];
		$select_vas = mysqli_query($mysqli, "SELECT SUM(VALOR_ASEGURADO)valor_a FROM `xipveripedidos` WHERE ESTADO = 1000 AND BODEGA_ZONA_ORIGEN='P001' AND NRO_PEDIDO_CTE='$pedido' GROUP BY NRO_PEDIDO_CTE");
		$dato_vas = mysqli_fetch_array($select_vas);
		$valorasegv = $dato_vas["valor_a"]; 
		$objPHPExcel->setActiveSheetIndex(0)
        		    ->setCellValue('A'.$ci,  $key['CONSECUTIVO'])
		            ->setCellValue('B'.$ci,  $key['NIT'])
		            ->setCellValue('C'.$ci,  $key['NOMBRE'])
		            ->setCellValue('D'.$ci,  $key['NRO_DOCUMENTO_PEDIDO'])
		            ->setCellValue('E'.$ci,  $key['NRO_PEDIDO_CTE'])
		            ->setCellValue('F'.$ci,  gregoriantojd(date("m", strtotime($key['FECHA_PEDIDO'])), date("d", strtotime($key['FECHA_PEDIDO'])), date("Y", strtotime($key['FECHA_PEDIDO']))))
		            ->setCellValue('G'.$ci,  gregoriantojd(date("m", strtotime($key['FECHA_ENTREGA'])), date("d", strtotime($key['FECHA_ENTREGA'])), date("Y", strtotime($key['FECHA_ENTREGA']))))
		            ->setCellValue('H'.$ci,  $key['CODIGO_CLIENTE'])
		            ->setCellValue('I'.$ci,  $key['NIT_DESTINATARIO'])
		            ->setCellValue('J'.$ci,  $key['NOMBRE_DESTINATARIO'])
		            ->setCellValue('K'.$ci,  $key['DIRECCION_DESTINATARIO'])
		            ->setCellValue('L'.$ci,  $key['TELEFONO_DEST'])
		            ->setCellValue('M'.$ci,  $key['CIUDAD_DEST'])
		            ->setCellValue('N'.$ci,  $key['CODIGO_CLIENTE_REEXP'])
		            ->setCellValue('O'.$ci,  $key['DIRECCION_REEXP'])
		            ->setCellValue('P'.$ci,  $key['CIUDAD_REEXP'])
		            ->setCellValue('Q'.$ci,  $key['BODEGA_ZONA_ORIGEN'])
		            ->setCellValue('R'.$ci,  $valorasegv)
		            ->setCellValue('S'.$ci,  $key['NOMBRE_DESTINATARIO_REEXP'])
		            ->setCellValue('T'.$ci,  $key['CODIGO_ARTICULO'])
		            ->setCellValue('U'.$ci,  $key['DESCRIPCION_ARTICULO'])
		            ->setCellValue('V'.$ci,  $key['CANTIDAD'])
		            ->setCellValue('W'.$ci,  $key['PRESENTACION'])
		            ->setCellValue('X'.$ci,  $key['NRO_LOTE'])
		            ->setCellValue('Y'.$ci,  $key['FECHA_VTO'])
		            ->setCellValue('Z'.$ci,  $key['VR_UNITARIO'])
		            ->setCellValue('AA'.$ci, $key['OBSERVACION'])
		            ->setCellValue('AB'.$ci, $key['ACONDICIONAR(SN)'])
		            ->setCellValue('AC'.$ci, $key['DESCRIP_ACONDICIONAMIENTO'])
		            ->setCellValue('AD'.$ci, $key['DIAS_CADUCIDAD'])
		            ->setCellValue('AE'.$ci, '')
		            ->setCellValue('AF'.$ci, $key['BLOQUEOS'])
		            ->setCellValue('AG'.$ci, $key['ORDEN_DE_COMPRA']);
            		$ci++;
	}
	$objPHPExcel->getActiveSheet()->setTitle('pedido');
		// Se activa la hoja para que sea la que se muestre cuando el archivo se abre
		$objPHPExcel->setActiveSheetIndex(0);

		// Se manda el archivo al navegador web, con el nombre que se indica (Excel2003)
		$np=date("Ymdhis");
		$name= 'PEDIDO'.$np.'.xls';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
		header('Content-Disposition: attachment;filename=PEDIDO_'.$np.'.XLS');
		header('Cache-Control: max-age=0');
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('C:\xampp\htdocs\devorion\back-end\verificador\PEDIDO_'.$np.'.XLS');
		$file = 'PEDIDO_'.$np.'.XLS';
		$destino='D:\LABWARE\INTERFASES\IN\P001\PEDIDO_'.$np.'.XLS';
		$current = file_get_contents($file);
		file_put_contents($destino, $current);
		unlink($file);
		
		$sql1 = "UPDATE xipveripedidos SET ESTADO=2000 WHERE ESTADO = 1000 AND BODEGA_ZONA_ORIGEN='P001'";
		$result = $mysqli->query($sql1);
}

exit();
if (in_array("P001", $q)) {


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

		$titulosColumnas = array('CONSECUTIVO','NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO','FECHA_PEDIDO','FECHA_ENTREGA','CODIGO_CLIENTE','NIT_DESTINATARIO','NOMBRE_DESTINATARIO','DIRECCION_DESTINATARIO','TELEFONO_DEST','CIUDAD_DEST','CODIGO_CLIENTE_REEXP','DIRECCION_REEXP','CIUDAD_REEXP','BODEGA_ZONA_ORIGEN','VALOR_ASEGURADO','NOMBRE_DESTINATARIO_REEXP','CODIGO_ARTICULO','DESCRIPCION_ARTICULO','CANTIDAD','PRESENTACION', 'NRO_LOTE','FECHA_VTO','VR_UNITARIO','OBSERVACION','ACONDICIONAR(SN)','DESCRIP_ACONDICIONAMIENTO','DIAS_CADUCIDAD','STATUS', 'BLOQUEOS', 'NRO_ORDEN_COMPRA');
		
		
            		
            		
		
		//Se agregan los datos de los alumnos
		$ci = 2; $np=0;
		$a = 1;
		$b = $_POST['b']; $c = $_POST['c']; $d = $_POST['d']; $e = $_POST['e']; $f = $_POST['f']; $g = $_POST['g'];
		$h = $_POST['h']; $i = $_POST['i']; $j = $_POST['j']; $k = $_POST['k']; $l = $_POST['l']; $m = $_POST['m'];
		$n = $_POST['n']; $o = $_POST['o']; $p = $_POST['p']; $q = $_POST['q']; $r = $_POST['r']; $s = $_POST['s'];
		$t = $_POST['t']; $u = $_POST['u']; $v = $_POST['v']; $w = $_POST['w']; $x = $_POST['x']; $y = $_POST['y'];
		$z = $_POST['z']; $aa = $_POST['aa']; $ab = $_POST['ab']; $ac = $_POST['ac']; $ad = $_POST['ad']; $ae = $_POST['ae']; 
		$af = $_POST['af']; $ag = $_POST['ag'];
	
		foreach( $b as $key => $na ) {
			if($q[$key]=="P001"){
  
			$objPHPExcel->setActiveSheetIndex(0)
        		    ->setCellValue('A'.$ci,  $a)
		            ->setCellValue('B'.$ci,  $b[$key])
		            ->setCellValue('C'.$ci,  $c[$key])
		            ->setCellValue('D'.$ci,  $d[$key])
		            ->setCellValue('E'.$ci,  $e[$key])
		            ->setCellValue('F'.$ci,  $f[$key])
		            ->setCellValue('G'.$ci,  $g[$key])
		            ->setCellValue('H'.$ci,  $h[$key])
		            ->setCellValue('I'.$ci,  $i[$key])
		            ->setCellValue('J'.$ci,  $j[$key])
		            ->setCellValue('K'.$ci,  $k[$key])
		            ->setCellValue('L'.$ci,  $l[$key])
		            ->setCellValue('M'.$ci,  $m[$key])
		            ->setCellValue('N'.$ci,  $n[$key])
		            ->setCellValue('O'.$ci,  $o[$key])
		            ->setCellValue('P'.$ci,  $p[$key])
		            ->setCellValue('Q'.$ci,  $q[$key])
		            ->setCellValue('R'.$ci,  $r[$key])
		            ->setCellValue('S'.$ci,  $s[$key])
		            ->setCellValue('T'.$ci,  $t[$key])
		            ->setCellValue('U'.$ci,  $u[$key])
		            ->setCellValue('V'.$ci,  $v[$key])
		            ->setCellValue('W'.$ci,  $w[$key])
		            ->setCellValue('X'.$ci,  $x[$key])
		            ->setCellValue('Y'.$ci,  $y[$key])
		            ->setCellValue('Z'.$ci,  $z[$key])
		            ->setCellValue('AA'.$ci,  $aa[$key])
		            ->setCellValue('AB'.$ci,  $ab[$key])
		            ->setCellValue('AC'.$ci,  $ac[$key])
		            ->setCellValue('AD'.$ci,  $ad[$key])
		            ->setCellValue('AE'.$ci,  $ae[$key])
		            ->setCellValue('AF'.$ci,  $af[$key])
		            ->setCellValue('AG'.$ci,  $ag[$key]);
		           
            		$ci++; $a++;
            		$np=$e[$key];
		}			
		}

		$objPHPExcel->getActiveSheet()->setTitle('pedido');
		// Se activa la hoja para que sea la que se muestre cuando el archivo se abre
		$objPHPExcel->setActiveSheetIndex(0);

		// Se manda el archivo al navegador web, con el nombre que se indica (Excel2003)
		$np=str_replace(' ','',$np);
		$name= 'PEDIDO'.$np.'.xls';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
		header('Content-Disposition: attachment;filename=PEDIDO_'.$np.'C.XLS');
		header('Cache-Control: max-age=0');
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('C:\xampp\htdocs\verificador5\PEDIDO_'.$np.'C.XLS');
		$file = 'PEDIDO_'.$np.'C.XLS';
		$destino='D:\LABWARE\INTERFASES\IN\P001\PEDIDO_'.$np.'C.XLS';
		$current = file_get_contents($file);
		file_put_contents($destino, $current);
		unlink($file);
		
	}


if (in_array("P003", $q)) {
	/** Se agrega la libreria PHPExcel */
	require_once 'PHPExcel/Classes/PHPExcel.php';
	//segundo archivo
	$objPHPExcel1 = new PHPExcel();

	// Se asignan las propiedades del libro
	$objPHPExcel1->getProperties()->setCreator("Codedrinks") //Autor
						 ->setLastModifiedBy("Codedrinks") //Ultimo usuario que lo modific¨®
						 ->setTitle("Reporte Excel con PHP y MySQL")
						 ->setSubject("Reporte Excel con PHP y MySQL")
						 ->setDescription("Reporte de alumnos")
						 ->setKeywords("Listado de Remisiones Pendientes")
						 ->setCategory("Reporte excel");

	$titulosColumnas = array('CONSECUTIVO','NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO','FECHA_PEDIDO','FECHA_ENTREGA','CODIGO_CLIENTE','NIT_DESTINATARIO','NOMBRE_DESTINATARIO','DIRECCION_DESTINATARIO','TELEFONO_DEST','CIUDAD_DEST','CODIGO_CLIENTE_REEXP','DIRECCION_REEXP','CIUDAD_REEXP','BODEGA_ZONA_ORIGEN','VALOR_ASEGURADO','NOMBRE_DESTINATARIO_REEXP','CODIGO_ARTICULO','DESCRIPCION_ARTICULO','CANTIDAD','PRESENTACION', 'NRO_LOTE','FECHA_VTO','VR_UNITARIO','OBSERVACION','ACONDICIONAR(SN)','DESCRIP_ACONDICIONAMIENTO','DIAS_CADUCIDAD','STATUS','BLOQUEOS', 'NRO_ORDEN_COMPRA');
	
	
					
	// Se agregan los titulos del reporte
	$objPHPExcel1->setActiveSheetIndex(0)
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
        		
	
	//Se agregan los datos de los alumnos
	$ci = 2; $np=0;
	$a = 1;
	$b = $_POST['b']; $c = $_POST['c']; $d = $_POST['d']; $e = $_POST['e']; $f = $_POST['f']; $g = $_POST['g'];
	$h = $_POST['h']; $i = $_POST['i']; $j = $_POST['j']; $k = $_POST['k']; $l = $_POST['l']; $m = $_POST['m'];
	$n = $_POST['n']; $o = $_POST['o']; $p = $_POST['p']; $q = $_POST['q']; $r = $_POST['r']; $s = $_POST['s'];
	$t = $_POST['t']; $u = $_POST['u']; $v = $_POST['v']; $w = $_POST['w']; $x = $_POST['x']; $y = $_POST['y'];
	$z = $_POST['z']; $aa = $_POST['aa']; $ab = $_POST['ab']; $ac = $_POST['ac']; $ad = $_POST['ad']; $ae = $_POST['ae']; $af = $_POST['af'];
		$ag = $_POST['ag'];
	asort($d);
	foreach( $d as $key => $na ) {
		if($q[$key]=="P003"){

		$objPHPExcel1->setActiveSheetIndex(0)
    		    ->setCellValue('A'.$ci,  $a)
	            ->setCellValue('B'.$ci,  $b[$key])
	            ->setCellValue('C'.$ci,  $c[$key])
	            ->setCellValue('D'.$ci,  $d[$key])
	            ->setCellValue('E'.$ci,  $e[$key])
	            ->setCellValue('F'.$ci,  $f[$key])
	            ->setCellValue('G'.$ci,  $g[$key])
	            ->setCellValue('H'.$ci,  $h[$key])
	            ->setCellValue('I'.$ci,  $i[$key])
	            ->setCellValue('J'.$ci,  $j[$key])
	            ->setCellValue('K'.$ci,  $k[$key])
	            ->setCellValue('L'.$ci,  $l[$key])
	            ->setCellValue('M'.$ci,  $m[$key])
	            ->setCellValue('N'.$ci,  $n[$key])
	            ->setCellValue('O'.$ci,  $o[$key])
	            ->setCellValue('P'.$ci,  $p[$key])
	            ->setCellValue('Q'.$ci,  $q[$key])
	            ->setCellValue('R'.$ci,  $r[$key])
	            ->setCellValue('S'.$ci,  $s[$key])
	            ->setCellValue('T'.$ci,  $t[$key])
	            ->setCellValue('U'.$ci,  $u[$key])
	            ->setCellValue('V'.$ci,  $v[$key])
	            ->setCellValue('W'.$ci,  $w[$key])
	            ->setCellValue('X'.$ci,  $x[$key])
	            ->setCellValue('Y'.$ci,  $y[$key])
	            ->setCellValue('Z'.$ci,  $z[$key])
	            ->setCellValue('AA'.$ci,  $aa[$key])
	            ->setCellValue('AB'.$ci,  $ab[$key])
	            ->setCellValue('AC'.$ci,  $ac[$key])
	            ->setCellValue('AD'.$ci,  $ad[$key])
	            ->setCellValue('AE'.$ci,  $ae[$key])
	            ->setCellValue('AF'.$ci,  $af[$key])
	            ->setCellValue('AG'.$ci,  $ag[$key]);
        		$ci++; $a++;
        		$np=$e[$key];
	}else{

	}			
	}
	 
	
	// Se asigna el nombre a la hoja
	
	//2do archivo

	// Se asigna el nombre a la hoja
	$objPHPExcel1->getActiveSheet()->setTitle('pedido');

	// Se activa la hoja para que sea la que se muestre cuando el archivo se abre
	$objPHPExcel1->setActiveSheetIndex(0);
	// Inmovilizar paneles 
	//$objPHPExcel1->getActiveSheet(0)->freezePane('A4');
	//$objPHPExcel1->getActiveSheet(0)->freezePaneByColumnAndRow(0,4);

	// Se manda el archivo al navegador web, con el nombre que se indica (Excel2003)
	$name= 'PEDIDO'.$np.'.xls';
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
	header('Content-Disposition: attachment;filename=PEDIDO'.$np.'A.XLS');
	header('Cache-Control: max-age=0');

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel1, 'Excel2007');
	$objWriter->save('C:\xampp\htdocs\devorion\back-end\verificador\PEDIDO_'.$np.'.XLS');
	$file = 'PEDIDO'.$np.'A.XLS';
	$destino='D:\LABWARE\INTERFASES\IN\P003\PEDIDO_'.$np.'A.XLS';
	$current = file_get_contents($file);
	file_put_contents($destino, $current);
	unlink($file);

}

if (in_array("P002", $q)) {
	/** Se agrega la libreria PHPExcel */
		require_once 'PHPExcel/Classes/PHPExcel.php';
	//segundo archivo
		$objPHPExcel2 = new PHPExcel();

		// Se asignan las propiedades del libro
		$objPHPExcel2->getProperties()->setCreator("Codedrinks") //Autor
							 ->setLastModifiedBy("Codedrinks") //Ultimo usuario que lo modific¨®
							 ->setTitle("Reporte Excel con PHP y MySQL")
							 ->setSubject("Reporte Excel con PHP y MySQL")
							 ->setDescription("Reporte de alumnos")
							 ->setKeywords("Listado de Remisiones Pendientes")
							 ->setCategory("Reporte excel");

		$titulosColumnas = array('CONSECUTIVO','NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO','FECHA_PEDIDO','FECHA_ENTREGA','CODIGO_CLIENTE','NIT_DESTINATARIO','NOMBRE_DESTINATARIO','DIRECCION_DESTINATARIO','TELEFONO_DEST','CIUDAD_DEST','CODIGO_CLIENTE_REEXP','DIRECCION_REEXP','CIUDAD_REEXP','BODEGA_ZONA_ORIGEN','VALOR_ASEGURADO','NOMBRE_DESTINATARIO_REEXP','CODIGO_ARTICULO','DESCRIPCION_ARTICULO','CANTIDAD','PRESENTACION', 'NRO_LOTE','FECHA_VTO','VR_UNITARIO','OBSERVACION','ACONDICIONAR(SN)','DESCRIP_ACONDICIONAMIENTO','DIAS_CADUCIDAD','STATUS','BLOQUEOS', 'NRO_ORDEN_COMPRA');
		
		
						
		// Se agregan los titulos del reporte
		$objPHPExcel2->setActiveSheetIndex(0)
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
            		
		
		//Se agregan los datos de los alumnos
		$ci = 2; $np=0;
		$a = 1;
		$b = $_POST['b']; $c = $_POST['c']; $d = $_POST['d']; $e = $_POST['e']; $f = $_POST['f']; $g = $_POST['g'];
		$h = $_POST['h']; $i = $_POST['i']; $j = $_POST['j']; $k = $_POST['k']; $l = $_POST['l']; $m = $_POST['m'];
		$n = $_POST['n']; $o = $_POST['o']; $p = $_POST['p']; $q = $_POST['q']; $r = $_POST['r']; $s = $_POST['s'];
		$t = $_POST['t']; $u = $_POST['u']; $v = $_POST['v']; $w = $_POST['w']; $x = $_POST['x']; $y = $_POST['y'];
		$z = $_POST['z']; $aa = $_POST['aa']; $ab = $_POST['ab']; $ac = $_POST['ac']; $ad = $_POST['ad']; $ae = $_POST['ae']; $af = $_POST['af'];
 		$ag = $_POST['ag'];

		foreach( $b as $key => $na ) {
			if($q[$key]=="P002"){
  
			$objPHPExcel2->setActiveSheetIndex(0)
        		    ->setCellValue('A'.$ci,  $a)
		            ->setCellValue('B'.$ci,  $b[$key])
		            ->setCellValue('C'.$ci,  $c[$key])
		            ->setCellValue('D'.$ci,  $d[$key])
		            ->setCellValue('E'.$ci,  $e[$key])
		            ->setCellValue('F'.$ci,  $f[$key])
		            ->setCellValue('G'.$ci,  $g[$key])
		            ->setCellValue('H'.$ci,  $h[$key])
		            ->setCellValue('I'.$ci,  $i[$key])
		            ->setCellValue('J'.$ci,  $j[$key])
		            ->setCellValue('K'.$ci,  $k[$key])
		            ->setCellValue('L'.$ci,  $l[$key])
		            ->setCellValue('M'.$ci,  $m[$key])
		            ->setCellValue('N'.$ci,  $n[$key])
		            ->setCellValue('O'.$ci,  $o[$key])
		            ->setCellValue('P'.$ci,  $p[$key])
		            ->setCellValue('Q'.$ci,  $q[$key])
		            ->setCellValue('R'.$ci,  $r[$key])
		            ->setCellValue('S'.$ci,  $s[$key])
		            ->setCellValue('T'.$ci,  $t[$key])
		            ->setCellValue('U'.$ci,  $u[$key])
		            ->setCellValue('V'.$ci,  $v[$key])
		            ->setCellValue('W'.$ci,  $w[$key])
		            ->setCellValue('X'.$ci,  $x[$key])
		            ->setCellValue('Y'.$ci,  $y[$key])
		            ->setCellValue('Z'.$ci,  $z[$key])
		            ->setCellValue('AA'.$ci,  $aa[$key])
		            ->setCellValue('AB'.$ci,  $ab[$key])
		            ->setCellValue('AC'.$ci,  $ac[$key])
		            ->setCellValue('AD'.$ci,  $ad[$key])
		            ->setCellValue('AE'.$ci,  $ae[$key])
		            ->setCellValue('AF'.$ci,  $af[$key])
		            ->setCellValue('AG'.$ci,  $ag[$key]);
            		$ci++; $a++;
            		$np=$e[1];
		}else{

		}			
		}
		 
		
		// Se asigna el nombre a la hoja
		
		//2do archivo

		// Se asigna el nombre a la hoja
		$objPHPExcel2->getActiveSheet()->setTitle('pedido');

		// Se activa la hoja para que sea la que se muestre cuando el archivo se abre
		$objPHPExcel2->setActiveSheetIndex(0);
		// Inmovilizar paneles 
		//$objPHPExcel2->getActiveSheet(0)->freezePane('A4');
		//$objPHPExcel2->getActiveSheet(0)->freezePaneByColumnAndRow(0,4);

		// Se manda el archivo al navegador web, con el nombre que se indica (Excel2007)
		$name= 'PEDIDO'.$np.'.xls';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
		header('Content-Disposition: attachment;filename=PEDIDO'.$np.'L.XLS');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel2, 'Excel2007');
		$objWriter->save('C:\xampp\htdocs\verificador5\PEDIDO'.$np.'L.XLS');
		$file = 'PEDIDO'.$np.'L.XLS';
		$destino='D:\LABWARE\INTERFASES\IN\P002\PEDIDO_'.$np.'L.XLS';
		$current = file_get_contents($file);
		file_put_contents($destino, $current);
		unlink($file);
		
	}

if (in_array("P004", $q)) {
	/** Se agrega la libreria PHPExcel */
	require_once 'PHPExcel/Classes/PHPExcel.php';
	//segundo archivo
	$objPHPExcel1 = new PHPExcel();

	// Se asignan las propiedades del libro
	$objPHPExcel1->getProperties()->setCreator("Codedrinks") //Autor
						 ->setLastModifiedBy("Codedrinks") //Ultimo usuario que lo modific¨®
						 ->setTitle("Reporte Excel con PHP y MySQL")
						 ->setSubject("Reporte Excel con PHP y MySQL")
						 ->setDescription("Reporte de alumnos")
						 ->setKeywords("Listado de Remisiones Pendientes")
						 ->setCategory("Reporte excel");

	$titulosColumnas = array('CONSECUTIVO','NIT', 'NOMBRE', 'NRO_PEDIDO_CTE', 'NRO_DOCUMENTO_PEDIDO','FECHA_PEDIDO','FECHA_ENTREGA','CODIGO_CLIENTE','NIT_DESTINATARIO','NOMBRE_DESTINATARIO','DIRECCION_DESTINATARIO','TELEFONO_DEST','CIUDAD_DEST','CODIGO_CLIENTE_REEXP','DIRECCION_REEXP','CIUDAD_REEXP','BODEGA_ZONA_ORIGEN','VALOR_ASEGURADO','NOMBRE_DESTINATARIO_REEXP','CODIGO_ARTICULO','DESCRIPCION_ARTICULO','CANTIDAD','PRESENTACION', 'NRO_LOTE','FECHA_VTO','VR_UNITARIO','OBSERVACION','ACONDICIONAR(SN)','DESCRIP_ACONDICIONAMIENTO','DIAS_CADUCIDAD','STATUS','BLOQUEOS', 'NRO_ORDEN_COMPRA');
	
	
					
	// Se agregan los titulos del reporte
	$objPHPExcel1->setActiveSheetIndex(0)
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
        		
	
	//Se agregan los datos de los alumnos
	$ci = 2; $np=0;
	$a = 1;
	$b = $_POST['b']; $c = $_POST['c']; $d = $_POST['d']; $e = $_POST['e']; $f = $_POST['f']; $g = $_POST['g'];
	$h = $_POST['h']; $i = $_POST['i']; $j = $_POST['j']; $k = $_POST['k']; $l = $_POST['l']; $m = $_POST['m'];
	$n = $_POST['n']; $o = $_POST['o']; $p = $_POST['p']; $q = $_POST['q']; $r = $_POST['r']; $s = $_POST['s'];
	$t = $_POST['t']; $u = $_POST['u']; $v = $_POST['v']; $w = $_POST['w']; $x = $_POST['x']; $y = $_POST['y'];
	$z = $_POST['z']; $aa = $_POST['aa']; $ab = $_POST['ab']; $ac = $_POST['ac']; $ad = $_POST['ad']; $ae = $_POST['ae']; $af = $_POST['af'];
		$ag = $_POST['ag'];
	asort($d);
	foreach( $d as $key => $na ) {
		if($q[$key]=="P004"){

		$objPHPExcel1->setActiveSheetIndex(0)
    		    ->setCellValue('A'.$ci,  $a)
	            ->setCellValue('B'.$ci,  $b[$key])
	            ->setCellValue('C'.$ci,  $c[$key])
	            ->setCellValue('D'.$ci,  $d[$key])
	            ->setCellValue('E'.$ci,  $e[$key])
	            ->setCellValue('F'.$ci,  $f[$key])
	            ->setCellValue('G'.$ci,  $g[$key])
	            ->setCellValue('H'.$ci,  $h[$key])
	            ->setCellValue('I'.$ci,  $i[$key])
	            ->setCellValue('J'.$ci,  $j[$key])
	            ->setCellValue('K'.$ci,  $k[$key])
	            ->setCellValue('L'.$ci,  $l[$key])
	            ->setCellValue('M'.$ci,  $m[$key])
	            ->setCellValue('N'.$ci,  $n[$key])
	            ->setCellValue('O'.$ci,  $o[$key])
	            ->setCellValue('P'.$ci,  $p[$key])
	            ->setCellValue('Q'.$ci,  $q[$key])
	            ->setCellValue('R'.$ci,  $r[$key])
	            ->setCellValue('S'.$ci,  $s[$key])
	            ->setCellValue('T'.$ci,  $t[$key])
	            ->setCellValue('U'.$ci,  $u[$key])
	            ->setCellValue('V'.$ci,  $v[$key])
	            ->setCellValue('W'.$ci,  $w[$key])
	            ->setCellValue('X'.$ci,  $x[$key])
	            ->setCellValue('Y'.$ci,  $y[$key])
	            ->setCellValue('Z'.$ci,  $z[$key])
	            ->setCellValue('AA'.$ci,  $aa[$key])
	            ->setCellValue('AB'.$ci,  $ab[$key])
	            ->setCellValue('AC'.$ci,  $ac[$key])
	            ->setCellValue('AD'.$ci,  $ad[$key])
	            ->setCellValue('AE'.$ci,  $ae[$key])
	            ->setCellValue('AF'.$ci,  $af[$key])
	            ->setCellValue('AG'.$ci,  $ag[$key]);
        		$ci++; $a++;
        		$np=$e[$key];
	}else{

	}			
	}
	 
	
	// Se asigna el nombre a la hoja
	
	//2do archivo

	// Se asigna el nombre a la hoja
	$objPHPExcel1->getActiveSheet()->setTitle('pedido');

	// Se activa la hoja para que sea la que se muestre cuando el archivo se abre
	$objPHPExcel1->setActiveSheetIndex(0);
	// Inmovilizar paneles 
	//$objPHPExcel1->getActiveSheet(0)->freezePane('A4');
	//$objPHPExcel1->getActiveSheet(0)->freezePaneByColumnAndRow(0,4);

	// Se manda el archivo al navegador web, con el nombre que se indica (Excel2003)
	$name= 'PEDIDO'.$np.'.xls';
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
	header('Content-Disposition: attachment;filename=PEDIDO'.$np.'CT.XLS');
	header('Cache-Control: max-age=0');

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel1, 'Excel2007');
	$objWriter->save('C:\xampp\htdocs\verificador5\PEDIDO'.$np.'CT.XLS');
	$file = 'PEDIDO'.$np.'CT.XLS';
	$destino='D:\LABWARE\INTERFASES\IN\P004\PEDIDO_'.$np.'CT.XLS';
	$current = file_get_contents($file);
	file_put_contents($destino, $current);
	unlink($file);
	
}