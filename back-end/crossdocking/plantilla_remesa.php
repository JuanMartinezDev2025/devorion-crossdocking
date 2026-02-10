
<?php
$path = 'C:/xampp/htdocs/devorion/back-end/crossdocking/PHAREX-01.png';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Remesa Terrestre de Carga - PHAREX</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
            background: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 10px;
        }
        th {
            background: #f0f0f0;
        }
        .logo-cell {
            text-align: center;
            vertical-align: middle;
            border: none;
        }
        .logo-img {
            width: 120px;
            height: auto;
        }
        .titulo-remesa {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            border: none;
        }
        .barcode-cell {
            text-align: right;
            border: none;
        }
        .section-title {
            font-weight: bold;
            background: #f8f8f8;
            text-align: left;
        }
        .observaciones {
            border: 1px solid #000;
            min-height: 30px;
            padding: 6px;
        }
        .footer-table td {
            border: 1px solid #000;
            font-size: 9px;
        }
        .firma {
            height: 40px;
        }
        .original {
            text-align: center;
            font-weight: bold;
            margin-top: 8px;
        }
    </style>
</head>
<body>
<?php foreach ($bultos as $i => $bulto): ?>
<table>
    <tr>
        <td class="logo-cell" rowspan="2" style="width: 25%;">
            <img src="<?= $base64 ?>" class="logo-img" alt="Logo PHAREX">
        </td>
        <td class="titulo-remesa" colspan="3">
            REMESA TERRESTRE DE CARGA<br>
            <span style="font-size:12px;">No. <?= htmlspecialchars($numero_remesa ?? '') ?></span>
        </td>
    </tr>
    <tr style="border: none;">
        <td colspan="3" style="border: none; padding-top: 2px; padding-bottom: 8px;">
            <span style="font-weight:bold;">FECHA ELABORACIÓN:</span> <?= htmlspecialchars($fecha_elaboracion ?? '') ?>
            &nbsp;&nbsp;&nbsp;&nbsp;
            <span style="font-weight:bold;">ORIGEN:</span> <?= htmlspecialchars($origen ?? '') ?>
            &nbsp;&nbsp;&nbsp;&nbsp;
            <span style="font-weight:bold;">DESTINO:</span> <?= htmlspecialchars($destino ?? '') ?>
        </td>
    </tr>
</table>

<table>
    <tr>
        <th>REMITENTE</th>
        <th>DIRECCIÓN</th>
        <th>TELÉFONO</th>
        <th>CIUDAD</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($remitente ?? '') ?></td>
        <td><?= htmlspecialchars($remitente_direccion ?? '') ?></td>
        <td><?= htmlspecialchars($remitente_telefono ?? '') ?></td>
        <td><?= htmlspecialchars($remitente_ciudad ?? '') ?></td>
    </tr>
</table>

<table>
    <tr>
        <th>DESTINATARIO</th>
        <th>DIRECCIÓN</th>
        <th>TELÉFONO</th>
        <th>CIUDAD</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($destinatario ?? '') ?></td>
        <td><?= htmlspecialchars($destinatario_direccion ?? '') ?></td>
        <td><?= htmlspecialchars($destinatario_telefono ?? '') ?></td>
        <td><?= htmlspecialchars($destinatario_ciudad ?? '') ?></td>
    </tr>
</table>

<table>
    <tr>
        <th>FLETES CON CARGO A</th>
        <th>DIRECCIÓN</th>
        <th>TELÉFONO</th>
        <th>CIUDAD</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($flete_cargo ?? '') ?></td>
        <td><?= htmlspecialchars($flete_direccion ?? '') ?></td>
        <td><?= htmlspecialchars($flete_telefono ?? '') ?></td>
        <td><?= htmlspecialchars($flete_ciudad ?? '') ?></td>
    </tr>
</table>

<table>
    <tr>
        <th>CONDUCTOR</th>
        <th>CEDULA</th>
        <th>PLACA</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($conductor ?? '') ?></td>
        <td><?= htmlspecialchars($conductor_cedula ?? '') ?></td>
        <td><?= htmlspecialchars($conductor_placa ?? '') ?></td>
    </tr>
</table>

<table>
    <tr>
        <th>EMPAQUE</th>
        <th>CANTIDAD</th>
        <th>KILOS</th>
        <th>CONTENIDO</th>
        <th>DOCUMENTO CLIENTE</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($empaque ?? '') ?></td>
        <td><?= htmlspecialchars($cantidad ?? '') ?></td>
        <td><?= htmlspecialchars($kilos ?? '') ?></td>
        <td><?= htmlspecialchars($contenido ?? '') ?></td>
        <td><?= htmlspecialchars($documento_cliente ?? '') ?></td>
    </tr>
</table>

<table>
    <tr>
        <th colspan="2">CONTENEDORES</th>
        <th>SELLOS</th>
    </tr>
    <tr style="height: 38px;">
        <td colspan="2" style="height: 38px; vertical-align: top;"><?= htmlspecialchars($contenedor ?? '') ?></td>
        <td style="height: 38px; vertical-align: top;"><?= htmlspecialchars($sellos ?? '') ?></td>
    </tr>
</table>

<table style="width:100%; border-collapse:collapse; margin-bottom:0;">
  <tr>
    <td style="width:60%; border:1px solid #000; border-right:1.5px solid #000; vertical-align:top; padding:6px; font-size:10px;">
        <b>OBSERVACIONES:</b><br>
        1. EL CARGAMENTO SE ENTREGARÁ EN LA MISMA FORMA Y CON EL NÚMERO DE UNOS DE CARGA RECIBIDAS POR EL TRANSPORTADOR.<br>
        2. LA EMPRESA TRANSPORTADORA DECLARA QUE LAS MERCANCÍAS ENTREGADAS Y RECIBE LAS UNIDADES DE CARGA CERRADA SIN VERIFICAR SU CONTENIDO. LA EMPRESA SE RESPONSABILIZA DE SU ENTREGA EN LA MISMA FORMA EN QUE LA RECIBIÓ.<br>
        3. LA EMPRESA TRANSPORTADORA CONCLUYE CON LA FIRMA DE ESTE DOCUMENTO Y CON LA ENTREGA DE LA MERCANCÍA.<br>
        4. EL CONTRATO DE TRANSPORTE SE RIGE POR LOS ARTÍCULOS 1010, 1011, 1027, 1028 DEL CÓDIGO DE COMERCIO.
    </td>
   <td style="width:40%; border-top:1px solid #000; border-right:1px solid #000; border-left:none; border-bottom:none; vertical-align:top; padding:6px; font-size:10px;">
    <div style="margin-bottom:32px;"><b>NOMBRE RECIBÍ CONFORME</b></div>
    <div style="margin-bottom:32px;"><b>FIRMA CÉDULA / NIT SELLO</b></div>
    <div style="margin-bottom:16px;">
        <b>FECHA RECIBO &nbsp;&nbsp;&nbsp;&nbsp; HORA</b><br>
        <div style="width: 60px; display: inline-block; border-bottom: 1px solid #333;"></div>
        <div style="width: 40px; display: inline-block; margin-left: 20px; border-bottom: 1px solid #333;"></div>
    </div>
</td>
</tr>
    <tr>
    <td style="width:60%; border-left:1px solid #000; border-bottom:1px solid #000; border-right:1.5px solid #000; border-top:none; height:80px; text-align:center; vertical-align:bottom; padding-bottom:8px;">
        <hr style="border:0; border-bottom:1.5px solid #000; margin:0 0 6px 0; width:100%;">
        <div style="font-weight:bold; margin-top:2px;">FIRMA AUTORIZADA PHAREX</div>
    </td>
    <td style="width:40%; border-right:1px solid #000; border-bottom:1px solid #000; border-left:none; border-top:none;"></td>
</tr>
</table>

<div style="border:1px solid #000; padding:6px; font-size:9px; margin-top:6px;">
    Autorizo el tratamiento de datos personales y a recibir información a través de los medios que PHAREX tiene habilitados para comunicarse conmigo, luego de conocer el manual de políticas y procedimientos disponible en <span style="text-decoration: underline;">https://www.pharex.com.co/web/portal/terminosycondiciones</span>
</div>

<div class="original">ORIGINAL</div>
<?php if ($i < count($bultos) - 1): ?>
    <div style="page-break-after: always;"></div>
<?php endif; ?>
<?php endforeach; ?>
</body>
</html>