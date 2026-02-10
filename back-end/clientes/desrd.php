<?php include("cadena.php"); echo"hola"; ?>
<form method="post" action="datos.php" enctype="multipart/form-data" >
<table class="table">
	<tr class="info">
		<th>ALMACEN</th>
		<th>ARTICULO</th>
		<th>MOVIMIENTO</th>
		<th>FECHA</th>
		<th>NRO_DOCUMENTO</th>
		<th>ZONA</th>
		<th>SITUACION</th>
		<th>LOTE</th>
		<th>CANTIDAD</th>
		<th>DTO_ENTRADA</th>
		
	</tr>
<?php $ic=1; $cb=0; $ce=0; $cm=0; $cj=0; $ck=0; $cx=0; $cq=0; $ct=0; $cu=0; $cv=0;
for ($row = 2; $row <= $highestRow; $row++){ 
	ini_set("display_errors", 1);
		$a=$sheet->getCell("A".$row)->getValue();
		$b=$sheet->getCell("B".$row)->getValue();
		$c=$sheet->getCell("C".$row)->getValue();
		$val = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($sheet->getCell("E".$row)->getValue()));
		$d=$val;
		$e=$sheet->getCell("F".$row)->getValue();
		$f=$sheet->getCell("G".$row)->getValue();
		$g=$sheet->getCell("H".$row)->getValue(); 
		$h=$sheet->getCell("K".$row)->getValue(); 
		$i=$sheet->getCell("L".$row)->getValue()*-1;
		$j=$sheet->getCell("AF".$row)->getValue();
		


		
?>
<tr>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="a[]" value="<?php echo $a; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="b[]" value="<?php echo $b; ?>"></td>
<td><input style="border:0; width:110px; text-align:center;" readonly type="text" name="c[]" value="<?php echo $c; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="d[]" value="<?php echo $d; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="e[]" value="<?php echo $e; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="f[]" value="<?php echo $f; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="g[]" value="<?php echo $g; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="h[]" value="<?php echo $h; ?>"></td>
<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="i[]" value="<?php echo $i; ?>"></td>
<td><input style="border:0;  text-align:center;" readonly type="text" name="j[]" value="<?php echo $j; ?>"></td>
</tr>
<?php
$ic++;		
}
?>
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
