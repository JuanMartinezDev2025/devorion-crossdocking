<?php
session_start();
$user = $_SESSION['username'] ?? 'SISTEMA';

// -----------------------------
// CONFIGURAR IP DE LA ZEBRA
// -----------------------------
$ip_impresora = '10.6.10.169';
$puerto = 9100;

// -----------------------------
// CONSULTAR BULTOS DESDE EL API
// -----------------------------

$api_url = "https://logissystem.com/devorion/back-end/crossdocking/apiEtiquetas.php?accion=consultar";  // Usa aquí la ruta real de tu API

$json_data = file_get_contents($api_url);
if ($json_data === false) {
    die('No se pudo obtener datos desde el API.');
}

$datos = json_decode($json_data, true);

if (!$datos['success'] || empty($datos['data'])) {
    die('No se encontraron bultos para imprimir.');
}

// -----------------------------
// IMPRIMIR CADA BULTO
// -----------------------------

$ultimoPedido = '';
$i = 0;

foreach ($datos['data'] as $row) {

    if ($row['pedido'] === $ultimoPedido) {
        $i++;
    } else {
        $i = 1;
        $ultimoPedido = $row['pedido'];

        // 🔥 Cambiar estado usando el API
        $nuevo_estado = ($row['tipo_servicio'] === 'DEDICADO') ? 'PENDIENTE POR DESPACHAR' : 'ETIQUETAS IMPRESAS';

        // Llamar al endpoint para actualizar estado
        $api_update = "https://logissystem.com/devorion/back-end/crossdocking/apiEtiquetas.php?pedido=" . urlencode($row['pedido']) . "&accion=actualizar";
        file_get_contents($api_update);
    }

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
        echo "No se pudo conectar a la impresora Zebra ($errno): $errstr <br>";
    } else {
        fwrite($socket, $zpl);
        fclose($socket);
        echo "Bulto $codigo_bulto enviado a imprimir.<br>";
    }
}
?>
