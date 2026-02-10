<?php 
$filename = "Relacion de Stock.xls";
header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=" . $filename);

 ?>
 <table border="1" cellpadding="2" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>CODART</th>
            <th>DESART</th>
            <th>CODLOT</th>
            <th>BODEGA</th>
            <th>CANTIDAD_PERCOS</th>
            <th>CANTIDAD_IP6</th>
        </tr>
    </thead>
    <tbody>
    	<?php  
    	$url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_stock.php';
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){
    	?>
    	<tr>
		  <td><?php echo $pedido['articulo']; ?></td>
		  <td><?php echo $pedido['nombre']; ?></td>
		  <td><?php echo $pedido['lote']; ?></td>
		  <td><?php echo $pedido['bodega']; ?></td>
		  <td><?php echo $pedido['cant_percos']; ?></td>
		  <td><?php echo $pedido['cant_ip6']; ?></td>
		  
		</tr>
		<?php } ?>
    </tbody>
</table>