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
				<th>SKU</th>
				<th>NOMBRE</th>
				<th>LOTE</th>
				<th>CANTIDAD</th>
				<th>EXISTE(S/N)</th>
				<th>MATRICULAS</th>
				<th>UBICACIONES</th>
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
				$a = $ic;
				$b = $sheet->getCell("E" . $row)->getValue();
				$c = $sheet->getCell("F" . $row)->getValue();
				$d = $sheet->getCell("J" . $row)->getValue();
				$e = $sheet->getCell("L" . $row)->getValue();
				//b-d
				$ped = 'http://129.146.151.238/bultos/axon_destruccion.php?codart=' . $b . '&codlot=' . $d;
				$estado = file_get_contents($ped);
				$info = json_decode($estado, true);
				$mts = $info["matricula"];
				$ubs = $info["ubicacion"];
				$f = $info["existe"];
				//echo 'Pedido:'.$doc.'=>'.$estado;
			?>
				<tr>
					<td><?php echo $a; ?></td>
					<td><?php echo $b; ?></td>
					<td><?php echo $c; ?></td>
					<td><?php echo $d; ?></td>
					<td><?php echo $e; ?></td>
					<td><?php echo $f; ?></td>
					<td><?php echo $mts; ?></td>
					<td><?php echo $ubs; ?></td>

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


		</div>


		<input type='submit' class="btn btn-primary" name='enviar' value="Importar" />
	</div>
	<br><br><br>