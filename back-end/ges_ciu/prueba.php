<?php
$dato_real = 'BUENOS AIRES';
$dato_cliente = '19110000-BUENOS AIRES';
$url = 'http://129.146.161.23/BackEnd_Orion/pedidos.php?poblacion_a='.base64_encode($dato_real).'&poblacion_n='.base64_encode($dato_cliente);
$info = file_get_contents($url);
echo $info;