<?php

require '../../vendor/autoload.php';
include('../../config/database.php');
use Dompdf\Dompdf;

$pedido = $_GET['numero_pedido'] ?? '';
if (!$pedido) die('No se especificó el pedido');

// Consulta los datos del pedido
$stmt = $mysqli->prepare("SELECT * FROM pedidos_crossdocking WHERE doc_comer = ?");
$stmt->bind_param('s', $pedido);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$bultos = [];
$stmt_bultos = $mysqli->prepare("SELECT * FROM bultos_crossdocking WHERE pedido = ?");
$stmt_bultos->bind_param('s', $pedido);
$stmt_bultos->execute();
$result_bultos = $stmt_bultos->get_result();
while ($bulto = $result_bultos->fetch_assoc()) {
    $bultos[] = $bulto;
}
if (!$row) die('Pedido no encontrado');

// Asigna variables para la plantilla
$numero_remesa = $row['doc_comer']; // Número de pedido
$fecha_elaboracion = $row['fe_creac'];
$origen = $row['cedi']; // O usa $row['ciudad_destino'] si prefieres
$destino = $row['ciudad_destino'];
$remitente = $row['cliente'];
$remitente_direccion = $row['direccion'];
$remitente_telefono = ''; // Si tienes el campo, asígnalo
$remitente_ciudad = $row['ciudad_destino'];
$destinatario = $row['cliente'];
$destinatario_direccion = $row['direccion'];
$destinatario_telefono = '';
$destinatario_ciudad = $row['ciudad_destino'];
$flete_cargo = $row['cliente'];
$flete_direccion = $row['direccion'];
$flete_telefono = '';
$flete_ciudad = $row['ciudad_destino'];
$conductor = ''; // Si tienes el campo, asígnalo
$conductor_cedula = '';
$conductor_placa = '';
$empaque = ''; // Puedes poner "Caja" o "Varios" si aplica
$cantidad = $row['cajas_aprox'];
$kilos = $row['peso_aprox_kg'];
$contenido = $row['tipo_servicio']; // O lo que corresponda
$documento_cliente = $row['doc_comer'];
$contenedor = '';
$sellos = '';
$observaciones = '';

// Carga la plantilla y reemplaza los valores
ob_start();
include 'plantilla_remesa.php';
$html = ob_get_clean();

// Genera el PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("remesa_{$pedido}.pdf", ["Attachment" => false]);