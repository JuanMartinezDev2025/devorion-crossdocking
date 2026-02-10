<form method="post" action="creaart.php" enctype="multipart/form-data" >
<table class="table" border="1">
	<tr class="info">
		<th style="text-align: center;">CLIENTE</th>
		<th style="text-align: center;">CODIGO</th>
		<th style="text-align: center;">ARTICULO</th>
		<th style="text-align: center;">TIPOPROD</th>
		<th style="text-align: center;">TIPOALM</th>
		<th style="text-align: center;">CONTROLADO</th>
		<th style="text-align: center;">ESPECIAL</th>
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
<?php $ic=1; $ca=0; $cb=0; $cc=0; $cd=0; $ce=0; $cf=0; $cg=0; $ci=0; $co=0; $cp=0; $cq=0; $cr=0; $ch=0;$cj=0;$ck=0;$cl=0;$cn=0;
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
		$r=trim($sheet->getCell("R".$row)->getValue());
		$s=trim($sheet->getCell("S".$row)->getValue());
		if ($d=='PROM' || $d=='MA') {
			$h=1;$i=1;$j=1;$k=1;$l=1;$n=9999;$o=1;$p=1;$q=1;$r=1;
		}
		if ($b==""){ break;}
		if ($a==""){ $ca++;}
		if ($b==""){ $cb++;}
		if ($c==""){ $cc++;}
		if ($d==""){ $cd++;}
		if ($e==""){ $ce++;}
		if ($f==""){ $cf++;}
		if ($g==""){ $cg++;}
		if ($h==""){ $ch++;}
		if ($i==""){ $ci++;}
		if ($j==""){ $cj++;}
		if ($k==""){ $ck++;}
		if ($l==""){ $cl++;}
		if ($m==""){ $cm++;}
		if ($n==""){ $cn++;}
		if ($o==""){ $co++;}
		if ($p==""){ $cp++;}
		if ($q==""){ $cq++;}
		if ($r==""){ $cr++;}
		if ($s==""){ $cs++;}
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
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="r[]" value="<?php echo $r; ?>"></td>
<td><input style="border:0; width:50px; text-align:center;" readonly type="text" name="s[]" value="<?php echo $s; ?>"></td>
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
if ($ca > 0) { echo "-Faltan Codigos de Division Columna A. <br>";}
if ($cb > 0) {	echo "-Faltan Codigos de Articulos Columna B <br>";}
if ($cc > 0) {	echo "-Faltan Descripciones de Articulos en la columna C <br>";}
if ($cd > 0) {	echo "-Faltan Tipo de Articulos en la columna D <br>";}
if ($ce > 0) { echo "-Faltan Tipo de almacenamiento en la columna E <br>";}
if ($cf > 0) { echo "-Faltan espcificar controlado en la columna F <br>";}
if ($cg > 0) { echo "-Faltan espcificar tipo especial en la columna G <br>";}
if ($ch > 0) { echo "-Faltan peso bruto de Articulos en la columna H <br>";}
if ($ci > 0) { echo "-Faltan peso neto de Articulos en la columna I <br>";}
if ($cj > 0) { echo "-Faltan ancho de Articulos en la columna J <br>";}
if ($ck > 0) { echo "-Faltan largo de Articulos en la columna K <br>";}
if ($cl > 0) { echo "-Faltan alto de Articulos en la columna L<br>";}
if ($cn > 0) { echo "-Faltan unidades por caja de Articulos en la columna N<br>";}

if ($cb>0 || $ca>0 || $cc>0 || $cd>0 || $ce>0|| $cf>0 || $cg>0 || $ch>0 || $ci>0 || $cj>0 || $ck>0 || $cl>0 || $cn>0) {
echo "<br><br><br>";	# code...
}else{
  ?>
</div>
		

<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
</form></div>
<br><br><br>
<?php
} ?>