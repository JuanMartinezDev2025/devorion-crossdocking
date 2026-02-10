<?php

include_once './util.php';

?>

<form method="post" action="datos_n.php" enctype="multipart/form-data" >
<input type="hidden" name="client" value="<?= $_POST['cliente'] ?>">
<table class="table">
	<thead>
		<tr class="info">
			<th>TIPO_PEDIDO</th>
			<th>MOTIVO_DEVOLUCION</th>
			<th>D_MOTIVO_DEVOLUCION</th>
			<th>CLIENTE</th>
			<th>D_CLIENTE</th>
			<th>ARTICULO</th>
			<th>DES_ARTICULO</th>
			<th>CANTIDAD_PEDIDA</th>
			<th>PRESENTACION_PEDIDO</th>
			<th>IMPORTE_NETO_LIN</th>
			<th>ALMACEN</th>
			<th>NOMBRE_ALMACEN</th>
			<th>EJERCICIO</th>
			<th>NUMERO_SERIE</th>
			<th>NUMERO_ALBARAN</th>
			<th>PRECIO_PRESENTACION</th>
			<th>FECHA_CADUDICAD</th>
			<th>FECHA_DEVOLUCION</th>
			<th>FECHA_VALORACION</th>
			<th>EJERCICIO_FACTURA</th>
			<th>NUMERO_SERIE_FRA</th>
			<th>NUMERO_FACTURA</th>
			<th>LABORATORIO</th>
			<th>NUMERO_LOTE_INT</th>
			<th>DOC_REFERENCIA</th>
			<th>DIRECCION</th>
			<th>DOMICILIO_ENVIO</th>
			<th>REG</th>
			<th>DPTO</th>
			<th>STATUS</th>
		</tr>
	</thead>
	<tbody>
<?php 

$START_ROW = 10; 

?>
<?php for($row = $START_ROW; $row < $highestRow; $row++): ?>
<?php
		$columnA = $sheet->getCell("A{$row}")->getValue();	
		$columnB = $sheet->getCell("B{$row}")->getValue();	
		$columnC = $sheet->getCell("C{$row}")->getValue();	
		$columnD = $sheet->getCell("D{$row}")->getValue();	
		$columnE = $sheet->getCell("E{$row}")->getValue();	
		$columnF = $sheet->getCell("F{$row}")->getValue();
		$columnG = $sheet->getCell("G{$row}")->getValue();	
		$columnH = $sheet->getCell("H{$row}")->getValue();	
		$columnI = $sheet->getCell("I{$row}")->getValue();	
		$columnJ = $sheet->getCell("J{$row}")->getValue();	
		$columnK = $sheet->getCell("K{$row}")->getValue();	
		$columnL = $sheet->getCell("L{$row}")->getValue();	
		$columnM = $sheet->getCell("N{$row}")->getValue();
		$columnN = $sheet->getCell("O{$row}")->getValue();	
		$columnO = $sheet->getCell("P{$row}")->getValue();	
		$columnP = $sheet->getCell("R{$row}")->getValue();	

		$tmp = str_replace('/', '-', $sheet->getCell("S{$row}")->getFormattedValue());
		$columnQ = date('Ymd', strtotime($tmp));	
		// $columnQ = $sheet->getCell("Q{$row}")->getFormattedValue();

		$tmp = str_replace('/', '-', $sheet->getCell("T{$row}")->getFormattedValue());
		$tmp_month = date('m', strtotime($tmp));
		$tmp_day = date('d', strtotime($tmp));
		$tmp_year = date('Y', strtotime($tmp));
		$columnR = get_julian_oracle($tmp_month, $tmp_day, $tmp_year);
		// $columnR = $sheet->getCell("R{$row}")->getFormattedValue();

		$tmp = str_replace('/', '-', $sheet->getCell("U{$row}")->getFormattedValue());
		$tmp_month = date('m', strtotime($tmp));
		$tmp_day = date('d', strtotime($tmp));
		$tmp_year = date('Y', strtotime($tmp));
		$columnS = get_julian_oracle($tmp_month, $tmp_day, $tmp_year);	
		// $columnS = $sheet->getCell("S{$row}")->getFormattedValue();

		$columnT = $sheet->getCell("V{$row}")->getValue();	
		$columnU = $sheet->getCell("W{$row}")->getValue();	
		$columnV = $sheet->getCell("X{$row}")->getValue();	
		$columnW = $sheet->getCell("Y{$row}")->getValue();	
		$columnX = $sheet->getCell("Z{$row}")->getValue();	
		$columnY = $sheet->getCell("AA{$row}")->getValue();	
		$columnZ = $sheet->getCell("AB{$row}")->getValue();	
		$columnAA = $sheet->getCell("AC{$row}")->getValue();	
		$columnAB = $sheet->getCell("AD{$row}")->getValue();	
		$columnAC = $sheet->getCell("AE{$row}")->getValue();	
		$columnAD = 100;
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
