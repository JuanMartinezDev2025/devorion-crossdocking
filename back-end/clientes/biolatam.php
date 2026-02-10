<?php include("cadena.php"); ?>
<style>
	.table-container {
		width: 100%;
		overflow-x: auto;
		padding: 10px;
	}

	.table-container table {
		width: 100%;
	}

	.table-container th {
		font-size: 10px;
	}

	.table-container td {
		font-size: 10px;
	}
</style>

<div class="table-container">
	<table class="table table-bordered" id="TablaExcel">
		<thead>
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
		</thead>
		<tbody>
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
			$fecha = date("d-m-y");
			for ($row = 2; $row <= $highestRow; $row++) {
				ini_set("display_errors", 1);
				$a = "";
				$b = $cliente;
				$c = "BIOLATAM SAS.";
				$d = $sheet->getCell("C" . $row)->getValue();
				$e = $sheet->getCell("D" . $row)->getValue();


				$di = date("d");
				$m = date("m");
				$y = date("Y");
				$jd = GregorianToJD($m, $di, $y);
				$f = $jd;
				$g = $jd;
				$h = $sheet->getCell("G" . $row)->getValue();
				$codc = $sheet->getCell("H" . $row)->getValue();
				if ($codc == "") {
					$i = $h;
				} else {
					$i = $codc;
				}

				$j = $sheet->getCell("I" . $row)->getValue();
				$cj = strlen($j);
				if ($cj > 60) {
					$ccj = 1;
				}
				$k = $sheet->getCell("J" . $row)->getValue();
				$l = $sheet->getCell("K" . $row)->getValue();
				$cl = strlen($l);
				if ($l > 60) {
					$ccl = 1;
				}
				$m = $sheet->getCell("L" . $row)->getValue();
				$n = "";
				$o = "";
				$p = "";
				$q = "";
				$r = "";
				$s = "";
				$t = $sheet->getCell("S" . $row)->getValue();
				$u = trim($sheet->getCell("T" . $row)->getValue());
				$v = $sheet->getCell("U" . $row)->getValue();
				$w = "";
				$x = $sheet->getCell("W" . $row)->getValue();
				$y = "";
				$z = "";
				$aa = $sheet->getCell("Z" . $row)->getValue();
				$ab = $sheet->getCell("AA" . $row)->getValue();
				$ac = $sheet->getCell("AB" . $row)->getValue();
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
				$cc = 0;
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
					<td>
						<?php echo $a; ?>
					</td>
					<td>
						<?php echo $b; ?>
					</td>
					<td>
						<?php echo $c; ?>
					</td>
					<td>
						<?php echo $d; ?>
					</td>
					<td>
						<?php echo $e; ?>
					</td>
					<td>
						<?php echo $f; ?>
					</td>
					<td>
						<?php echo $g; ?>
					</td>
					<td>
						<?php echo $h; ?>
					</td>
					<td>
						<?php echo $i; ?>
					</td>
					<td>
						<?php echo $j; ?>
					</td>
					<td>
						<?php echo $k; ?>
					</td>
					<td>
						<?php echo $l; ?>
					</td>
					<td>
						<?php echo $ciudad; ?>
					</td>
					<td>
						<?php echo $n; ?>
					</td>
					<td>
						<?php echo $o; ?>
					</td>
					<td>
						<?php echo $p; ?>
					</td>
					<td>
						<?php echo $q; ?>
					</td>
					<td>
						<?php echo $r; ?>
					</td>
					<td>
						<?php echo $s; ?>
					</td>
					<td>
						<?php echo $t; ?>
					</td>
					<td>
						<?php echo $u; ?>
					</td>
					<td>
						<?php echo $v; ?>
					</td>
					<td>
						<?php echo $w; ?>
					</td>
					<td>
						<?php echo $x; ?>
					</td>
					<td>
						<?php echo $y; ?>
					</td>
					<td>
						<?php echo $z; ?>
					</td>
					<td>
						<?php echo $aa; ?>
					</td>
					<td>
						<?php echo $ab; ?>
					</td>
					<td>
						<?php echo $ac; ?>
					</td>
					<td>
						<?php echo $ad; ?>
					</td>
					<td>
						<?php echo $ae; ?>
					</td>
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
					<td>
						<?php echo $ag; ?>
					</td>
				</tr>
				<?php
				$ic++;
			}
			?>
		</tbody>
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
			if ($cj > 0) {
				echo "-Faltan datos en la columna J <br>";
			}
			if ($ccl > 0) {
				echo "-El campo excede los 60 caracteres permitidos<br>";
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
				# code...
			} else {
				?>
			</div>


			<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
			</form>
		</div>
		<br><br><br>
		<?php
			} ?>