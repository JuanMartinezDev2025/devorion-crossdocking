<?php
$filename = "Relacion_pedidos_solistica.xls";
header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=" . $filename);
session_start();
$bodega = $_SESSION['bodega'];
date_default_timezone_set('America/Bogota');
include('../../config/database.php');

$d = $_GET['fd'] . ' 00:00:00';
$h = $_GET['fh'] . ' 23:59:59';
$agencia = $_GET['agencia'];
//cod_pedido='R87940635'

if ($bodega == 'todos') {
	$sql = "SELECT * FROM bultos_pedido_cab pc, datos_auxiliares da 
	WHERE pc.cod_pedido=da.cod_pedido AND pc.fecha_lectura BETWEEN '$d' AND '$h' AND 
	pc.confirmacion_pedido IN ('integrado','cerrado') AND pc.agencia='$agencia'";
	$query = mysqli_query($mysqli, $sql) or die('Error en la consulta' . mysqli_error($mysqli));
} else {
	$query = mysqli_query($mysqli, "SELECT * FROM bultos_pedido_cab pc, datos_auxiliares da WHERE pc.cod_pedido=da.cod_pedido AND pc.fecha_lectura BETWEEN '$d' AND '$h' AND 
	pc.confirmacion_pedido IN ('integrado','cerrado') AND pc.bodega='$bodega' AND pc.agencia='$agencia'") or die('Error en la consulta' . mysqli_error($mysqli));
}

?>
<table border="1" cellpadding="2" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>DIVISION</th>
			<th>CODIGO_DESTINATARIO</th>
			<th>NIT_O_CC</th>
			<th>NOMBRE_DESTINATARIO</th>
			<th>CODIGO_DANE</th>
			<th>DIRECCION</th>
			<th>TIPO_DE_SERVICIO</th>
			<th>CAJAS_CARGA_SECA</th>
			<th>KILOS_CARGA_SECA</th>
			<th>CAJAS_CARGA_FRIA</th>
			<th>KILOS_CARGA_FRIO</th>
			<th>VOLUMEN</th>
			<th>DOCUMENTO1</th>
			<th>DOCUMENTO2</th>
			<th>DOCUMENTO3</th>
			<th>DOCUMENTO4</th>
			<th>VALOR_DECLARADO</th>
			<th>ORDEN_DE_COMPRA</th>
			<th>OBSERVACION</th>
			<th>REMESA</th>
		</tr>
	</thead>
	<tbody>
		<?php while ($pedido = mysqli_fetch_array($query)) {
			$cp = $pedido['cod_pedido'];
			$ts = 0;
			$tf = 0;
			$te = 0;
			$queryl = mysqli_query($mysqli, "SELECT caja, COUNT(*) nro_caja FROM `bultos_pedido_lin` WHERE cod_pedido='$cp' GROUP BY caja") or die('Error en la consulta' . mysqli_error($mysqli));
			while ($row = mysqli_fetch_array($queryl)) {
				$tc = $row['caja'];
				if ($tc == 'S') {
					$ts = $row['nro_caja'];
				}
				if ($tc == 'F') {
					$tf = $row['nro_caja'];
				}
				if ($tc == 'E') {
					$te = $row['nro_caja'];
				}
			}
		?>
			<tr>
				<td><?php echo 'D' . $pedido['divi_solistica']; ?></td>
				<td><?php echo $pedido['codigo_cliente']; ?></td>
				<td><?php echo $pedido['codigo_cliente']; ?></td>
				<td><?php echo $pedido['cliente']; ?></td>
				<td><?php echo 'D' . $pedido['dane']; ?></td>
				<td><?php echo $pedido['direccion']; ?></td>
				<td></td>
				<td><?php echo $ts; ?></td>
				<td><?php echo $pedido['peso_seco']; ?></td>
				<td><?php echo $tf; ?></td>
				<td><?php echo $pedido['peso_frio']; ?></td>
				<td></td>
				<td><?php echo $pedido['cod_pedido']; ?></td>
				<td></td>
				<td></td>
				<td></td>
				<td><?php echo $pedido['importe']; ?></td>
				<td><?php echo $pedido['cod_pedido']; ?></td>
				<td><?php echo $pedido['observaciones']; ?></td>
				<td><?php echo $pedido['remesa']; ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>