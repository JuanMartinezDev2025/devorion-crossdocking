<?php 	
	// function servier($pedido,$valores){
	// 	$tempped;
	// 	$tempval;
	// 	$ped = '';
	// 	$temp = 0;
	// 	$sw = 0;
	// 	$j = 0;
		
	// 	for($i = 0;$i < sizeof($pedido);$i++){
	// 		if($sw == 0){
	// 			$ped = $pedido[$i];
	// 			$temp += $valores[$i];
	// 			$sw = 1;
	// 		} else {
	// 			if($pedido[$i] == $nom){
	// 				$temp += $valores[$i];
	// 			}else{
	// 				$tempped[$j] = $nom;
	// 				$tempval[$j] = $temp;
	// 				$temp = $valores[$i];
	// 				$ped = $pedido[$i];
	// 				$j++;
	// 			}
	// 		}
	// 	}
	// 	return array('pedido'=>$tempped,'suma'=>$tempval);
	// }
	
	// function servier($pedido,$valor){
    //     $response;
	// 	$temp = 0;
	// 	$j = 0;
	// 	$pedidos_unicos = array_unique($pedido);
		
	// 	for($i = 0;$i < sizeof($pedido);$i++){
	// 		if(array_key_exists($i,$pedidos_unicos)){
	// 			for($x = 0; $x < sizeof($pedido);$x++){
	// 				if($pedidos_unicos[$i] == $pedido[$x]){
	// 					$temp += $valor[$x];
	// 				}
	// 			}
	// 			$response[$j][0] = $pedidos_unicos[$i];
	// 			$response[$j][1] = $temp;
	// 			$temp = 0;
	// 			$j++;
	// 		}
	// 	}
	// 	return $response;
    // }
?>