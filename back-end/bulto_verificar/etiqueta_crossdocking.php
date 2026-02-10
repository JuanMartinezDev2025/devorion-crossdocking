<?php

// -----------------------------
// CONFIGURAR IP DE LA ZEBRA
// -----------------------------
$ip_impresora = '10.6.10.169';  // Cambia por la IP de tu impresora
$puerto = 9100; // Puerto por defecto de Zebra

$numero_pedido = $_GET['numero_pedido'] ?? '';

if (empty($numero_pedido)) {
    die('No se proporcionó número de pedido.');
}

// -----------------------------
// CONSULTAR BULTOS DESDE API — Usando cURL
// -----------------------------

$api_url = "https://logissystem.com/devorion/back-end/crossdocking/apiEtiquetas.php?pedido=$numero_pedido&accion=consultar";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die('Error al conectar con el API: ' . curl_error($ch));
}

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($http_code !== 200) {
    die("El API respondió con código HTTP $http_code");
}

curl_close($ch);

$data = json_decode($response, true);

if (!$data || $data['success'] !== true) {
    die('No se encontraron bultos para el pedido o error en el API.');
}

$bultos = $data['data'];

if (count($bultos) === 0) {
    die('No hay bultos para imprimir.');
}

// -----------------------------
// RECORRER Y GENERAR ZPL
// -----------------------------

$i = 0;
foreach ($bultos as $row) {
    $i++;

    $pedido = $row['pedido'];
    $remesa = $row['remesa'];
    $cliente = strtoupper($row['cliente']);
    $direccion = strtoupper($row['direccion']);
    $ciudad = strtoupper($row['ciudad_destino']);
    $agencia = 'PHAREX';
    $codigo_bulto = $row['id'];
    $numero_bulto = $i . ' / ' . $row['total_bultos'];

    // -----------------------------
    // GENERAR ZPL
    // -----------------------------

    $zpl = "^XA
^PW812
^LL812

^CF0,40
^FO50,30^FDROTULO DE BULTO^FS

^CF0,30
^FO50,80^FDPEDIDO: $pedido^FS
^FO50,120^FDREMESA: $remesa^FS
^FO50,160^FDCLIENTE: $cliente^FS

^FO50,210^FDDIRECCION:^FS
^FO50,250^FB700,3,0,L,0^FD$direccion^FS

^FO50,320^FDCIUDAD: $ciudad^FS

^FO50,370^FDAGENCIA: $agencia^FS
^FO50,410^FDCODIGO BULTO: $codigo_bulto^FS
^FO50,450^FDNUMERO BULTO: $numero_bulto^FS

^BY3,2,100
^FO50,520^BCN,100,Y,N,N
^FD$codigo_bulto^FS

^XZ";

    // -----------------------------
    // ENVIAR A IMPRESORA POR SOCKET
    // -----------------------------

    $socket = fsockopen($ip_impresora, $puerto, $errno, $errstr, 10);

    if (!$socket) {
        echo "? No se pudo conectar a la impresora Zebra ($errno): $errstr <br>";
    } else {
        fwrite($socket, $zpl);
        fclose($socket);
        echo "? Bulto $codigo_bulto enviado a imprimir.<br>";
    }
}

// -----------------------------
// FINALIZAR — Cambiar estado del pedido en API
// -----------------------------

$api_actualizar = "https://logissystem.com/devorion/back-end/crossdocking/apiEtiquetas.php?pedido=$numero_pedido&accion=actualizar";

$ch2 = curl_init();
curl_setopt($ch2, CURLOPT_URL, $api_actualizar);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_TIMEOUT, 10);

$response_actualizar = curl_exec($ch2);

if (curl_errno($ch2)) {
    echo "<br>? No se pudo actualizar el estado en el API: " . curl_error($ch2);
} else {
    echo "<br>? Estado actualizado correctamente después de imprimir.";
}

curl_close($ch2);

?>
