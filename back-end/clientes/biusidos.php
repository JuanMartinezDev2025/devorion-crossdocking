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
				<th>VERIFICADO</th>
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
			$ce = 0;
			$cm = 0;
			$cj = 0;
			$ck = 0;
			$cx = 0;
			$cq = 0;
			$ct = 0;
			$cu = 0;
			$cv = 0;
			$ccp = 0;
			for ($row = 2; $row <= $highestRow; $row++) {
				$cc = 0;
				ini_set("display_errors", 1);
				$a = "";
				$b = "901197168-2";
				$c = "BIOSIDUS COLOMBIA S.A.S";
				$d = $sheet->getCell("E" . $row)->getValue();
				$e = $sheet->getCell("E" . $row)->getValue();
				$di = date("d");
				$m1 = date("m");
				$y = date("Y");
				$jd = GregorianToJD($m1, $di, $y);
				$f = $jd;
				$g = $jd;
				$h = str_replace("'", "", $sheet->getCell("I" . $row)->getValue());
				$i = str_replace("'", "", $sheet->getCell("I" . $row)->getValue());
				$j = $sheet->getCell("J" . $row)->getValue();
				$k = $sheet->getCell("O" . $row)->getValue();
				$l = $sheet->getCell("L" . $row)->getValue();
				$m = $sheet->getCell("P" . $row)->getValue();
				$n = $sheet->getCell("N" . $row)->getValue();
				$o = $sheet->getCell("O" . $row)->getValue();
				$p = $sheet->getCell("P" . $row)->getValue();
				$q = $sheet->getCell("Q" . $row)->getValue();
				$r = $sheet->getCell("R" . $row)->getValue();
				$s = $sheet->getCell("S" . $row)->getValue();
				$t = $sheet->getCell("T" . $row)->getValue();
				$u = $sheet->getCell("U" . $row)->getValue();
				$v = $sheet->getCell("V" . $row)->getValue();
				$w = "";
				$x = str_replace("'", "", $sheet->getCell("X" . $row)->getValue());
				$y = "";
				$z = "";
				$aa = $sheet->getCell("AA" . $row)->getValue();
				;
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
				$query = mysqli_query($mysqli, "SELECT * FROM provincias WHERE dato_real='$m1'");
				$num = mysqli_num_rows($query);
				if ($num == 0) {
					$ciudad = '';
					$cc++;
					$ccp++;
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
						<?php //ccp

							$consul_division = consul_divsion($mysqli, $i);
							$codart = $t.'-'.$consul_division;
							$valArticulo = consul_articulo_ip6($mysqli, $codart);
							$valPedido = valPedido($d, $consul_division);

							if (
								$cq > 0 ||
								$cx > 0 ||
								$ccp > 0 ||
								$cb > 0 ||
								$ce > 0 ||
								$cm > 0 ||
								$cj > 0 ||
								$ck > 0 ||
								$ct > 0 ||
								$cu > 0 ||
								$cv > 0 ||
								// $valCliente == null ||
								$valArticulo == null ||
								$valPedido != null
							) {
								echo "Error";
							} else {
								echo "Aprobado";
							}
							?>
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
							<option value="0000000000">Comercial</option>
							<option value="0000000030">Institucional</option>
						</select>
					</td>
					<td>
						<?php echo $ag; ?>
					</td>
				</tr>

				<?php $ic++;
			} ?>
		</tbody>
	</table>
	<hr>
	<div class="panel panel-info">
		<div class="panel-heading">

			<h4><i class='glyphicon glyphicon-search'></i> Novedad del Archivo</h4>
		</div>
		<div class="panel-body">
			<?php //ccp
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

			// if($valCliente == null){
			// 	echo "-No se encontro Cliente <br>";
			// }

			if($valArticulo == null){
				echo "-No se encontro Articulo<br>";
			}

			if($valPedido != null){
				echo "-No se encontro el Pedido <br>";
			}

			if ($cb > 0 || $ce > 0 || $cm > 0 || $cj > 0 || $ck > 0 || $ct > 0 || $cu > 0 || $cv > 0
			|| $valArticulo == null || $valPedido != null) {
				# code...
			} else {
				?>
			</div>

			<input type='submit' class="btn btn-primary" value="Importar" onclick="call_table()" />
		<?php } ?>
	</div>
	<br><br><br>
</div>