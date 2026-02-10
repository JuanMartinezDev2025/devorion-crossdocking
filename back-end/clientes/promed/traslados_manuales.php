<?php

include_once './util.php';

?>

<form method="post" action="datos_n.php" enctype="multipart/form-data" >
<input type="hidden" name="client" value="<?= $_POST['cliente'] ?>">
<table class="table">
	<thead>
		<tr class="info">
			<th>ALMACEN</th>
			<th>NOMBRE_ALMACEN</th>
			<th>ARTICULO</th>
			<th>D_ARTICULO</th>
			<th>LABORATORIO</th>
			<th>FECHA_VALOR</th>
			<th>NRO_DOC</th>
			<th>ZONA</th>
			<th>DESCRIPCION_ZONA</th>
			<th>SIT</th>
			<th>UBICACION</th>
			<th>F_MOVIM</th>
			<th>LOTE_INT</th>
			<th>MOVIMIENTO</th>
			<th>DESC_MOVIMIENTO</th>
			<th>TIPO_MOVIMIENTO</th>
			<th>COD_TIPO_MAT</th>
			<th>TIPO_MATERIAL</th>
			<th>ORGANIZACION_COMPRAS</th>
			<th>ORDEN_FABRICACION</th>
			<th>CODIGO_ORG_PLANTA</th>
			<th>P_M_P_</th>
			<th>P_U_C_</th>
			<th>P__STD</th>
			<th>COSTE</th>
			<th>IMP_PMP</th>
			<th>IMP_UPC</th>
			<th>IMP_STD</th>
			<th>T_LIN</th>
			<th>CLIENTE</th>
			<th>NOMBRE_CLIENTE</th>
			<th>NUMERO_LOTE_PRO</th>
			<th>NUMERO_LOTE_CLI</th>
			<th>LOTE_INFORMATIVO</th>
			<th>SERIE_NUMERACION</th>
			<th>NUMERO_ALBARAN</th>
			<th>GRAN_LOTE</th>
			<th>FECHA_CADUDICAD</th>
			<th>LOTE_ORIGINAL</th>
			<th>CANTIDAD_UNIDAD1</th>
			<th>CODIGO_ALMACEN_DESTINO</th>
			<th>NOMBRE_ALMACEN_DESTINO</th>
			<th>CODIGO_MOVIMIENTO</th>
			<th>STATUS</th>
		</tr>
	</thead>
	<tbody>
<?php 
$START_ROW = 9; 

?>
<?php for($row = $START_ROW; $row < $highestRow; $row++): ?>

<?php
		$columnA = $sheet->getCell("A{$row}")->getValue();	
		$columnB = $sheet->getCell("B{$row}")->getValue();	
		$columnC = $sheet->getCell("C{$row}")->getValue();	
		$columnD = $sheet->getCell("D{$row}")->getValue();	
		$columnE = $sheet->getCell("E{$row}")->getValue();	

		$tmpF = str_replace('/', '-', $sheet->getCell("F{$row}")->getFormattedValue());
		$tmp_month = date('m', strtotime($tmpF));
		$tmp_day = date('d', strtotime($tmpF));
		$tmp_year = date('Y', strtotime($tmpF));
		$columnF = juliantojd($tmp_month, $tmp_day, $tmp_year) - 13;

		$columnG = $sheet->getCell("G{$row}")->getValue();	
		$columnH = $sheet->getCell("H{$row}")->getValue();	
		$columnI = $sheet->getCell("I{$row}")->getValue();	
		$columnJ = $sheet->getCell("J{$row}")->getValue();	
		$columnK = $sheet->getCell("K{$row}")->getValue();	
		$columnL = $sheet->getCell("L{$row}")->getValue();	
		$columnM = $sheet->getCell("M{$row}")->getValue();
		$columnN = $sheet->getCell("N{$row}")->getValue();	
		$columnO = $sheet->getCell("O{$row}")->getValue();	
		$columnP = $sheet->getCell("P{$row}")->getValue();	
		$columnQ = $sheet->getCell("Q{$row}")->getValue();	
		$columnR = $sheet->getCell("R{$row}")->getValue();	
		$columnS = $sheet->getCell("S{$row}")->getValue();	
		$columnT = $sheet->getCell("T{$row}")->getValue();	
		$columnU = $sheet->getCell("U{$row}")->getValue();	
		$columnV = $sheet->getCell("V{$row}")->getValue();	
		$columnW = $sheet->getCell("W{$row}")->getValue();	
		$columnX = $sheet->getCell("X{$row}")->getValue();	
		$columnY = $sheet->getCell("Y{$row}")->getValue();	
		$columnZ = $sheet->getCell("Z{$row}")->getValue();	
		$columnAA = $sheet->getCell("AA{$row}")->getValue();	
		$columnAB = $sheet->getCell("AB{$row}")->getValue();	
		$columnAC = $sheet->getCell("AC{$row}")->getValue();	
		$columnAD = $sheet->getCell("AD{$row}")->getValue();	
		$columnAE = $sheet->getCell("AE{$row}")->getValue();	
		$columnAF = $sheet->getCell("AF{$row}")->getValue();	
		$columnAG = $sheet->getCell("AG{$row}")->getValue();	
		$columnAH = $sheet->getCell("AH{$row}")->getValue();	
		$columnAI = $sheet->getCell("AI{$row}")->getValue();	
		$columnAJ = $sheet->getCell("AJ{$row}")->getValue();	
		$columnAK = $sheet->getCell("AK{$row}")->getValue();	

		$columnAL = date('Ymd', strtotime($sheet->getCell("AL{$row}")->getValue()));
		// $tmpAL = $sheet->getCell("AL{$row}")->getValue();
		// $columnAL = strdate_format($tmpAL, 'Ymd');
		$columnAM = $sheet->getCell("AM{$row}")->getValue();	
		$columnAN = $sheet->getCell("AN{$row}")->getValue();	
		$columnAO = $sheet->getCell("AO{$row}")->getValue();	
		$columnAP = $sheet->getCell("AP{$row}")->getValue();	
		$columnAQ = $sheet->getCell("AW{$row}")->getValue();	
		$columnAR = 100;
?>
		<tr>
			
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="a[]" value="<?= $columnA ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="b[]" value="<?= $columnB ?>">
			</td>
			<td>
				<input style="border:0; width:110px; text-align:center;" readonly type="text" name="c[]" value="<?= $columnC ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="d[]" value="<?= $columnD ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="e[]" value="<?= $columnE ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="f[]" value="<?= $columnF ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="g[]" value="<?= $columnG ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="h[]" value="<?= $columnH ?>">
			</td>
			<td>
				<input style="border:0; width:90px; text-align:center;" readonly type="text" name="i[]" value="<?= $columnI ?>">
			</td>
			<td>
				<input style="border:0;  text-align:center;" readonly type="text" name="j[]" value="<?= $columnJ ?>">
			</td>
			<td>
				<input style="border:0;  text-align:center;" readonly type="text" name="k[]" value="<?= $columnK ?>">
			</td>
			<td>
				<input style="border:0;  text-align:center;" readonly type="text" name="l[]" value="<?= $columnL ?>">
			</td>
			<td>
				<input style="border:0;  text-align:center;" readonly type="text" name="m[]" value="<?= $columnM ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="n[]" value="<?= $columnN ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="o[]" value="<?= $columnO ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="p[]" value="<?= $columnP ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="q[]" value="<?= $columnQ ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="r[]" value="<?= $columnR ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="s[]" value="<?= $columnS ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="t[]" value="<?= $columnT ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="u[]" value="<?= $columnU ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="v[]" value="<?= $columnV ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="w[]" value="<?= $columnW ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="x[]" value="<?= $columnX ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="y[]" value="<?= $columnY ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="z[]" value="<?= $columnZ ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="aa[]" value="<?= $columnAA ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ab[]" value="<?= $columnAB ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ac[]" value="<?= $columnAC ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ad[]" value="<?= $columnAD ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ae[]" value="<?= $columnAE ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="af[]" value="<?= $columnAF ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ag[]" value="<?= $columnAG ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ah[]" value="<?= $columnAH ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ai[]" value="<?= $columnAI ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="aj[]" value="<?= $columnAJ ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ak[]" value="<?= $columnAK ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="al[]" value="<?= $columnAL ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="am[]" value="<?= $columnAM ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="an[]" value="<?= $columnAN ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ao[]" value="<?= $columnAO ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ap[]" value="<?= $columnAP ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="aq[]" value="<?= $columnAQ ?>">
			</td>
			<td>
				<input style="border:0; width:70px; text-align:center;" readonly type="text" name="ar[]" value="<?= $columnAR ?>">
			</td>
		</tr>	
<?php endfor; ?>
	</tbody>
</table>
<hr>
	<div class="panel panel-info">
		<div class="panel-heading">
		    
			<h4><i class='glyphicon glyphicon-search'></i> Novedad del Archivo</h4>
		</div>
		<div class="panel-body">
			
</div>
<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
</div>
</form>
<br><br><br>
