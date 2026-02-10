<form method="post" action="creaarto.php" enctype="multipart/form-data" >
<table class="table" border="1">
	<tr class="info">
		<th style="text-align: center;">CLIENTE</th>
		<th style="text-align: center;">CODIGO</th>
		<th style="text-align: center;">ARTICULO</th>
		<th style="text-align: center;">TIPOPROD</th>
		<th style="text-align: center;">TIPOALM</th>
		<th style="text-align: center;">PESOBUNI</th>
		<th style="text-align: center;">PESONUNI</th>
		<th style="text-align: center;">ANCHOUNI</th>
		<th style="text-align: center;">LARGOUNI</th>
		<th style="text-align: center;">ALTOUNI</th>
		<th style="text-align: center;">EAN</th>
		<th style="text-align: center;">UNICAJA</th>
		<th style="text-align: center;">PESOCAJA</th>
		<th style="text-align: center;">LARGOCAJA</th>
		<th style="text-align: center;">ANCHOCAJA</th>
		<th style="text-align: center;">ALTOCAJA</th>
		<th style="text-align: center;">DUN14</th>
		<th style="text-align: center;">TIPOREC</th>
	</tr>
<?php $ic=1; $ca=0; $cb=0; $cc=0; $cd=0; $ce=0; $cf=0; $cg=0; $ci=0; $co=0; $cp=0; $cq=0; $cr=0; 
for ($row = 2; $row <= $highestRow; $row++){ 
	ini_set("display_errors", 1);
		$a=$coddiv;
		$b=trim($sheet->getCell("B".$row)->getValue());
		$c=trim($sheet->getCell("C".$row)->getValue());
		$d=trim($sheet->getCell("D".$row)->getValue());
		$e=trim($sheet->getCell("E".$row)->getValue());
		$f=trim($sheet->getCell("F".$row)->getValue());
		$g=trim($sheet->getCell("G".$row)->getValue());
		$h=trim($sheet->getCell("H".$row)->getValue());
		$i=trim($sheet->getCell("I".$row)->getValue());
		$j=trim($sheet->getCell("J".$row)->getValue());
		$k=trim($sheet->getCell("K".$row)->getValue());
		$l=trim($sheet->getCell("L".$row)->getValue());
		$m=trim($sheet->getCell("M".$row)->getValue());
		$n=trim($sheet->getCell("N".$row)->getValue());
		$o=trim($sheet->getCell("O".$row)->getValue());
		$p=trim($sheet->getCell("P".$row)->getValue());
		$q=trim($sheet->getCell("Q".$row)->getValue());
		if ($d=='PROM' || $d=='MA') {
			$f=1;$g=1;$h=1;$i=1;$j=1;$k=1;$l=9999;$m=1;$n=1;$o=1;$p=1;
		}
		if ($b==""){ break;}
		if ($a==""){ $ca++;}
		if ($b==""){ $cb++;}
		if ($c==""){ $cc++;}
		if ($d==""){ $cd++;}
		if ($e==""){ $ce++;}
		if ($f==""){ $cf++;}
		if ($g==""){ $cg++;}
		if ($i==""){ $ci++;}
		if ($o==""){ $co++;}
		if ($p==""){ $cp++;}
		if ($q==""){ $cq++;}
		if ($r==""){ $cr++;}
		$ciudad=0; $m1=eliminar_tildes($m);
$query=mysqli_query($con,"SELECT * FROM provincias WHERE dato_real='$m1'");
$num=mysqli_num_rows($query);
if ($num == 0) {
	$ciudad=$m1;
}else{
$rw=mysqli_fetch_array($query);
$ciudad=utf8_decode(utf8_encode($rw['dato_cliente']));
}
?>
<tr>
<td><input style="border:0; width: 130px; text-align:center;" readonly type="text" name="a[]" value="<?php echo $a; ?>"></td>
<td><input style="border:0; width:260px; text-align:center;" readonly type="text" name="b[]" value="<?php echo $b; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="c[]" value="<?php echo $c; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="d[]" value="<?php echo $d; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="e[]" value="<?php echo $e; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="f[]" value="<?php echo $f; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="g[]" value="<?php echo $g; ?>"></td>
<td><input style="border:0; width:110px; text-align:center;" readonly type="text" name="h[]" value="<?php echo $h; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="i[]" value="<?php echo $i; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="j[]" value="<?php echo $j; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="k[]" value="<?php echo $k; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="l[]" value="<?php echo $l; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="m[]" value="<?php echo $ciudad; ?>"></td>
<td><input style="border:0; width:110px; text-align:center;" readonly type="text" name="n[]" value="<?php echo $n; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="o[]" value="<?php echo $o; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="p[]" value="<?php echo $p; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="q[]" value="<?php echo $q; ?>"></td>
<td>
	<select name="t[]">
		<option value="CUARENTENA">CUARENTENA</option>
		<option value="APTO">APTO</option>
	</select>
</td>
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
			
<?php
if ($ca > 0) { echo "-Faltan Codigos de Articulos Columna A. <br>";}
if ($cb > 0) {	echo "-Faltan descripcion de Articulos columna B <br>";}
if ($cc > 0) {	echo "-Faltan Peso bruto de Articulos en la columna C <br>";}
if ($cd > 0) {	echo "-Faltan Peso neto de Articulos en la columna D <br>";}
if ($ce > 0) { echo "-Faltan el ancho de Articulos en la columna E <br>";}
if ($cf > 0) { echo "-Faltan el largo de Articulos en la columna F <br>";}
if ($cg > 0) { echo "-Faltan el alto de Articulos en la columna G <br>";}
if ($ci > 0) { echo "-Faltan unidad por caja de Articulos en la columna I <br>";}
if ($co > 0) { echo "-Faltan division de cliente de Articulos en la columna O <br>";}
if ($cp > 0) { echo "-Faltan tipo de productos de Articulos en la columna P <br>";}
if ($cq > 0) { echo "-Faltan tipo de almacenamiento de Articulos<br>";}

if ($cb>0 || $ca>0 || $cc>0 || $cd>0 || $ce>0|| $cf>0 || $cg>0 || $ci>0 || $co>0 || $cp>0 || $cq>0) {
echo "<br><br><br>";	# code...
}else{
  ?>
</div>
		

<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
</form></div>
<br><br><br>
<?php
} ?>