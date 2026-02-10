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
				<th>VERIFICAR ERRROR</th>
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
			<?php
			$ic = 1;
			$cb = 0;
			$ccd = 0;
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
				$cc = 0;
				$ccd++;
				ini_set("display_errors", 1);
				$ano = date('Y');
				$a = "";
				$b = $sheet->getCell("B" . $row)->getValue();
				$c = $sheet->getCell("C" . $row)->getValue();
				$d = $sheet->getCell("E" . $row)->getValue();
				$e = $sheet->getCell("D" . $row)->getValue() . '-' . $ano;
				//FECHA JULIANA
				$di = date("d");
				$m1 = date("m");
				$y = date("Y");
				$jd = GregorianToJD($m1, $di, $y);
				$f = $jd;
				$g = $jd;
				$h = $sheet->getCell("I" . $row)->getValue();
				$i = $sheet->getCell("I" . $row)->getValue();
				$j = $sheet->getCell("R" . $row)->getValue();
				$k = $sheet->getCell("S" . $row)->getValue();
				$l = $sheet->getCell("L" . $row)->getValue();
				$m = $sheet->getCell("T" . $row)->getValue();
				$n = "";
				$o = "";
				$p = "";
				$q = "";
				$r = "";
				$s = "";
				$t = $sheet->getCell("U" . $row)->getValue();
				$u = $sheet->getCell("V" . $row)->getValue();
				$v = $sheet->getCell("W" . $row)->getValue();
				$w = "";
				$x = "";
				$y = "";
				$z = "";
				$aa = "";
				$ab = "";
				$ac = "";
				$ad = "";
				$ae = "";
				$af = "";
				$ag = $sheet->getCell("E" . $row)->getValue();
				if ($a == "") {
					$a = $ic;
					$cx = 1;
					$col_a = 1;
				}
				if ($q == "") {
					$q = $bodega;
					$cq = 1;
					$col_q = 1;
				}
				if ($h == "") {
					$h = $i;
					$col_h = 1;
				}
				if ($b == "") {
					$cb++;
					$col_b = 1;
				}
				if ($e == "") {
					$ce++;
					$col_e = 1;
				}
				if ($m == "") {
					$cm++;
					$col_m = 1;
				}
				if ($j == "") {
					$cj++;
					$col_j = 1;
				}
				if ($k == "") {
					$ck++;
					$col_k = 1;
				}
				if ($t == "") {
					$ct++;
					$col_t = 1;
				}
				if ($u == "") {
					$cu++;
					$col_u = 1;
				}
				if ($v == "") {
					$cv++;
					$col_v = 1;
				}
				$ciudad = 0;
				$m1 = eliminar_tildes($m);
				$query = mysqli_query($mysqli, "SELECT * FROM provincias WHERE dato_real='$m1'");
				$num = mysqli_num_rows($query);
				if ($num == 0) {
					$ciudad = '';
					$cc++;
					$ciudad = $m1;
				} else {
					$rw = mysqli_fetch_array($query);
					$ciudad = utf8_decode(utf8_encode($rw['dato_cliente']));
				}
			?>
				<tr>
					<td><?php echo $a; ?></td>
					<td>
						<?php
						if (
							$cb > 0 ||
							$ce > 0 ||
							$cm > 0 ||
							$cc > 0 ||
							$cj > 0 ||
							$ck > 0 ||
							$ct > 0 ||
							$cu > 0 ||
							$cv > 0
						) {
							echo "Error";
						} else {
							echo "Aprobado";
						}
						?>
					</td>
					<td><?php echo $b; ?></td>
					<td><?php echo $c; ?></td>
					<td><?php echo $d; ?></td>
					<td><?php echo $e; ?></td>
					<td><?php echo $f; ?></td>
					<td><?php echo $g; ?></td>
					<td><?php echo $h; ?></td>
					<td><?php echo $i; ?></td>
					<td><?php echo $j; ?></td>
					<td><?php echo $k; ?></td>
					<td><?php echo $l; ?></td>
					<td><?php echo $ciudad; ?></td>
					<td><?php echo $n; ?></td>
					<td><?php echo $o; ?></td>
					<td><?php echo $p; ?></td>
					<td><?php echo $q; ?></td>
					<td><?php echo $r; ?></td>
					<td><?php echo $s; ?></td>
					<td><?php echo $t; ?></td>
					<td><?php echo $u; ?></td>
					<td><?php echo $v; ?></td>
					<td><?php echo $w; ?></td>
					<td><?php echo $x; ?></td>
					<td><?php echo $y; ?></td>
					<td><?php echo $z; ?></td>
					<td><?php echo $aa; ?></td>
					<td><?php echo $ab; ?></td>
					<td><?php echo $ac; ?></td>
					<td><?php echo $ad; ?></td>
					<td><?php echo $ae; ?></td>
					<td>
						<select>
							<option value="0000000000">Disponible</option>
							<option value="00000000V0">Venta Especial</option>
							<option value="0000000010">MM Muestra Medica</option>
						</select>
					</td>
					<td><?php echo $ag; ?></td>
				</tr>
			<?php
				$ic++;
			}
			?>
		</tbody>
	</table>
</div>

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
		if ($ccd > 0) {
			echo "-Faltan datos en la columna M porque no se encontro la ciudad en la tabla <br>";
		}
		if ($cj > 0) {
			echo "-Faltan datos en la columna J <br>";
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
	<input type='submit' class="btn btn-primary" onclick="call_table()" />
	<br><br><br>
<?php } ?>