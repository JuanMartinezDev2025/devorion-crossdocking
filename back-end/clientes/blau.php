<?php include("cadena.php"); ?>
<form method="post" action="datos_pharex.php" enctype="multipart/form-data">
	<table class="table">
		<tr class="info">
			<th>CONSECUTIVO</th>
			<th>NIT</th>
			<th>NOMBRE</th>
			<th>NRO_PEDIDO_CTE</th>
			<th>NRO_DOCUMENTO_PEDIDO</th>
			<th>FECHA_PEDIDO</th>
			<th>FECHA_ENTREGA</th>
			<th>CODIGO_CLIENTE</th>
			<th>NIT_DESTINATARIO</th>
			<th>NOMBRE_DESTINATARIO</th>
			<th>DIRECCION_DESTINATARIO</th>
			<th>TELEFONO_DEST</th>
			<th>CIUDAD_DEST</th>
			<th>CODIGO_CLIENTE_REEXP</th>
			<th>DIRECCION_REEXP</th>
			<th>CIUDAD_REEXP</th>
			<th>BODEGA_ZONA_ORIGEN</th>
			<th>VALOR_ASEGURADO</th>
			<th>NOMBRE_DESTINATARIO_REEXP</th>
			<th>CODIGO_ARTICULO</th>
			<th>DESCRIPCION_ARTICULO</th>
			<th>CANTIDAD</th>
			<th>PRESENTACION</th>
			<th>NRO_LOTE</th>
			<th>FECHA_VTO</th>
			<th>VR_UNITARIO</th>
			<th>OBSERVACION</th>
			<th>ACONDICIONAR(SN)</th>
			<th>DESCRIP_ACONDICIONAMIENTO</th>
			<th>DIAS_CADUCIDAD</th>
			<th>STATUS</th>
			<th>BLOQUEOS</th>
			<th>ORDEN_DE_COMPRA</th>
		</tr>
		<?php $ic = 1;
		$cb = 0;
		$ce = 0;
		$cm = 0;
		$cj = 0;
		$ck = 0;
		$cx = 0;
		$cq = 0;
		$ct = 0;
		$cu = 0;
		$cv = 0;
		for ($row = 2; $row <= $highestRow; $row++) {
			ini_set("display_errors", 1);
			$a = "";
			$b = $sheet->getCell("B" . $row)->getValue();
			$c = "BLAU FARMACEUTICA COLOMBIA SAS";
			$npe = $sheet->getCell("E" . $row)->getValue();
			if ($npe == "") {
				$d = 'F' . $sheet->getCell("D" . $row)->getValue();
				$e = 'F' . $sheet->getCell("D" . $row)->getValue();
			} else {
				$d = 'R' . $npe;
				$e = 'R' . $npe;
			}
			$di = date("d");
			$m1 = date("m");
			$y = date("Y");
			$jd = GregorianToJD($m1, $di, $y);
			$f = $jd;
			$g = $jd;
			$h = $sheet->getCell("H" . $row)->getValue();
			$i = $sheet->getCell("I" . $row)->getValue();
			$j = $sheet->getCell("J" . $row)->getValue();
			$ccj = strlen($j);
			if ($cj > 60) {
				$ccj = 1;
			}

			$k = $sheet->getCell("O" . $row)->getValue();

			$l = $sheet->getCell("L" . $row)->getValue();
			$ccl = strlen($l);
			if ($cl > 10) {
				$ccl = 1;
			}

			$m = $sheet->getCell("P" . $row)->getValue();

			$n = "";
			$o = "";
			$p = "";
			$q = "";
			$r = "";
			$s = "";
			$t = $sheet->getCell("T" . $row)->getValue();
			$u = $sheet->getCell("U" . $row)->getValue();
			$v = $sheet->getCell("V" . $row)->getValue();
			$w = "";
			$x = $sheet->getCell("X" . $row)->getValue();
			$y = "";
			$z = "";
			$aa = $sheet->getCell("AA" . $row)->getValue();
			$ab = $sheet->getCell("AB" . $row)->getValue();
			$ac = $sheet->getCell("AC" . $row)->getValue();
			$ad = "";
			$ae = "";
			$af = "";
			$ag = '';
			if ($a == "") {
				$a = $ic;
				$cx = 1;
			}
			if ($q == "") {
				$q = $bodega;
				$cq = 1;
			}
			if ($h == "") {
				$h = $i;
			}
			if ($b == "") {
				$cb++;
			}
			if ($e == "") {
				$ce++;
			}
			if ($m == "") {
				$cm++;
			}
			if ($j == "") {
				$cj++;
			}
			if ($k == "") {
				$ck++;
			}
			if ($t == "") {
				$ct++;
			}
			if ($u == "") {
				$cu++;
			}
			if ($v == "") {
				$cv++;
			}
			$ciudad = 0;
			$m1 = eliminar_tildes($m);
			$query = mysqli_query($con, "SELECT * FROM provincias WHERE dato_real='$m1'");
			$num = mysqli_num_rows($query);
			if ($num == 0) {
				$ciudad = '';
				$cc++;
				$ciudad = $m1;
			} else {
				$rw = mysqli_fetch_array($query);
				$ciudad = utf8_decode(utf8_encode($rw['dato_cliente']));
				$fecha_actual1 = date("Y-m-d");
				$fecha_actual = date("d-m-Y");
				//sumo 1 día
				$dia = $rw['dia'];
				$datestart = strtotime($fecha_actual1);
				$datesuma = 15 * 86400;
				$diasemana = date('N', $datestart);
				$totaldias = $diasemana + $dia;
				$findesemana = intval($totaldias / 5) * 2;
				$diasabado = $totaldias % 5;
				if ($diasabado == 6)
					$findesemana++;
				if ($diasabado == 0)
					$findesemana = $findesemana - 2;

				$total = (($dia + $findesemana) * 86400) + $datestart;
				$fe = date('d-m-Y', $total);
				$m1 = substr($fe, 3, 2);
				$d1 = substr($fe, 0, 2);
				$y1 = substr($fe, 6, 4);
				$g = GregorianToJD($m1, $d1, $y1);
			}

			?>
			<tr>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="a[]"
						value="<?php echo $a; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="b[]"
						value="<?php echo $b; ?>"></td>
				<td><input style="border:0; width:110px; text-align:center;" readonly type="text" name="c[]"
						value="<?php echo $c; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="d[]"
						value="<?php echo $d; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="e[]"
						value="<?php echo $e; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="f[]"
						value="<?php echo $f; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="g[]"
						value="<?php echo $g; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="h[]"
						value="<?php echo $h; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="i[]"
						value="<?php echo $i; ?>"></td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="j[]" value="<?php echo $j; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="k[]" value="<?php echo $k; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="l[]" value="<?php echo $l; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="m[]"
						value="<?php echo $ciudad; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="n[]"
						value="<?php echo $n; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="o[]"
						value="<?php echo $o; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="p[]"
						value="<?php echo $p; ?>"></td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="q[]" value="<?php echo $q; ?>">
				</td>
				<td><input style="border:0; text-align:center;" readonly type="text" name="r[]" value="<?php echo $r; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="s[]" value="<?php echo $s; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="t[]" value="<?php echo $t; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="u[]" value="<?php echo $u; ?>">
				</td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="v[]"
						value="<?php echo $v; ?>"></td>
				<td><input style="border:0; width:90px; text-align:center;" readonly type="text" name="w[]"
						value="<?php echo $w; ?>"></td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="x[]" value="<?php echo $x; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="y[]" value="<?php echo $y; ?>">
				</td>
				<td><input style="border:0;  text-align:center;" readonly type="text" name="z[]" value="<?php echo $z; ?>">
				</td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="aa[]"
						value="<?php echo $aa; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="ab[]"
						value="<?php echo $ab; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="ac[]"
						value="<?php echo $ac; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="ad[]"
						value="<?php echo $ad; ?>"></td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="ae[]"
						value="<?php echo $ae; ?>"></td>
				<td>
					<select name="af[]">
						<?php
						require_once("config/db.php"); //Contiene las variables de configuracion para conectar a la base de datos
						require_once("config/conexion.php"); //Contiene funcion que conecta a la base de datos
						$query = mysqli_query($con, "select * from calificaciones");
						while ($r = mysqli_fetch_array($query)) { ?>
							<option value="<?php echo $r['calificacion']; ?>"><?php echo $r['descripcion']; ?></option>
						<?php } ?>
					</select>
				</td>
				<td><input style="border:0; width:70px; text-align:center;" readonly type="text" name="ag[]"
						value="<?php echo $ag; ?>"></td>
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
			if ($cq > 0) {
				echo "-Se le agrego bodega de Origen. <br>";
			}
			if ($cx > 0) {
				echo "-Se le agragaron los consecutivos. <br> Fallas: <br>";
			}
			if ($cb > 0) {
				echo "-Faltan datos en la columna B <br>";
			}
			if ($ce > 0) {
				echo "-Faltan datos en la columna E <br>";
			}
			if ($cm > 0) {
				echo "-Faltan datos en la columna M <br>";
			}
			if ($cc > 0) {
				echo "-Faltan datos en la columna M porque no se encontro la ciudad en la tabla <br>";
			}
			if ($ccj > 0) {
				echo "-El campo excede los 60 caracteres permitidos en la columna J,reducir caracteres <br>";
			}
			if ($ccl > 0) {
				echo "-El campo excede los 10 caracteres permitidos en la columna L,reducir caracteres <br>";
			}
			if ($ck > 0) {
				echo "-Faltan datos en la columna K <br>";
			}
			if ($ct > 0) {
				echo "-Faltan datos en la columna T <br>";
			}
			if ($cu > 0) {
				echo "-Faltan datos en la columna U <br>";
			}
			if ($cv > 0) {
				echo "-Faltan datos en la columna V <br>";
			}
			if ($cb > 0 || $ce > 0 || $cm > 0 || $cj > 0 || $ck > 0 || $ct > 0 || $cu > 0 || $cv > 0) {
				echo "Esto es";
			} else {
				?>
			</div>

			<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
		</div>
	</form>
	<br><br><br>
	<?php
			} ?>