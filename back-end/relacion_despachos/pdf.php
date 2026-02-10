<?php

include "../../config/database.php";
date_default_timezone_set('America/Bogota');

$organizacion = $_GET['agencia'];
$estado = $_GET['estado'];
$fecha_ini = $_GET['fecha_ini'].' 00:00:00';
$fecha_fin = $_GET['fecha_fin'].' 23:59:59';

$valor_acumulado = 0;
$total_despachos = 0;
$total_cajas = 0;
$total_estibas = 0;

// funciones para alimentacion de tabla
function consul_pedidos($mysqli, $organizacion, $estado, $fecha_ini, $fecha_fin)
{
    $sql = "SELECT * FROM bultos_pedido_cab WHERE 
    agencia = '$organizacion' AND 
    confirmacion_pedido = '$estado' AND 
    fecha_lectura BETWEEN '$fecha_ini' AND '$fecha_fin'";

    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}


require_once '../../lib/dompdf_nightly/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->set_option('dpi', 90);
$dompdf->setPaper('A4', 'landscape');

ob_start();

// $nombreImagen = "./colompack.png";
// $imagenBase64 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="widtd=device-widtd, initial-scale=1.0">

    <style>
        table {
            border-collapse: collapse;
            font-family: sans-serif;
        }

        td {
            white-space: nowrap;
        }

        .double-hr {
            border: none;
            border-top: 1px solid black;
            margin: 5px 0;
            position: relative;
        }

        .double-hr::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            border-top: 1px solid black;
        }
    </style>

</head>

<body>

    <div>
        <div style="text-align: center;">
            <h4 style="font-size: 10px;">RELACIÓN DE DESPACHOS</h4>
        </div>

        <div style="text-align: center;">
            <strong style="font-size: 10px;">Fecha: </strong>
            <strong style="font-size: 10px;"><?php echo date('d-m-Y');?></strong>
        </div>
        <br>

        <div style="text-align: center;">
            <strong style="font-size: 10px;">Planilla Nro: 1</strong> 
        </div>
        <br>

        <div style="text-align: center;">
            <strong style="font-size: 10px;">CLIENTE: </strong><strong style="font-size: 10px;"><?php echo ucfirst($organizacion)?></strong>
        </div>
    </div>
    <div style="margin-top: 10px; text-align: center;">
        <table border="1" style="font-size: 9px; margin: 0 auto;">
            <thead>
                <tr>
                    <th>Remesa</th>
                    <th>Destinatario</th>
                    <th>Direccion</th>
                    <th>Ciudad</th>
                    <th>Departamento</th>
                    <th>Cajas</th>
                    <th>Kilos</th>
                    <th>Est.</th>
                    <th>Documento</th>
                    <th>Observaciones</th>
                    <th>Vr. Declarado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $consul_pedidos = consul_pedidos($mysqli, $organizacion, $estado, $fecha_ini, $fecha_fin);
                foreach ($consul_pedidos as $key) {

                    $total_despachos++;
                    $total_cajas += $key['cajas_fisica'];
                    // $total_kilos = ;

                    switch ($key['agencia']) {
                        case 'PHAREX':
                            $remesa = $key['remesa'];
                            $file_rote = "http://129.146.151.238/orion/logitrack.php?guias=$remesa";
                            $datos = file_get_contents($file_rote);
                            $datos_uso = json_decode($datos, true);
                            break;

                        case 'OPENGALD':
                            $remesa = $key['remesa'];
                            $file_rote = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                            $datos = file_get_contents($file_rote);
                            $datos_uso = json_decode($datos, true);
                            break;

                        case 'OPENCELTA':
                            $remesa = $key['remesa'];
                            $file_rote = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                            $datos = file_get_contents($file_rote);
                            $datos_uso = json_decode($datos, true);
                            break;

                        case 'OPENLOG':
                            $remesa = $key['remesa'];
                            $file_rote = "http://129.146.151.238/orion/solistica.php?guias=$remesa";
                            $datos = file_get_contents($file_rote);
                            $datos_uso = json_decode($datos, true);
                            break;
                    }

                    $valor_acumulado += $datos_uso['valor_declarado'];
                    ?>
                    <tr>
                        <td>
                            <?php echo $key['remesa']; ?>
                        </td>
                        <td>
                            <?php echo $key['cliente']; ?>
                        </td>
                        <td>
                            <?php echo $key['direccion']; ?>
                        </td>
                        <td>
                            <?php echo $datos_uso['poblacion']; ?>
                        </td>
                        <td>
                            <?php //echo $key[''];?>
                        </td>
                        <td>
                            <?php echo $key['cajas_fisica']; ?>
                        </td>
                        <td>0</td>
                        <td>
                            <?php echo "est." ?>
                        </td>
                        <td>
                            <?php echo $key['cod_pedido']; ?>
                        </td>
                        <td>
                            <?php echo $datos_uso['obs']; ?>
                        </td>
                        <td style="text-align: right;">
                            <?php echo number_format($datos_uso['valor_declarado'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div style="text-align: center;">
        <hr>
        <table style="margin: 0 auto;">
            <tr>
                <td></td>
                <td colspan="2"></td>
                <td style="font-size: 10px; text-align: right; width: 175px;">Total Declarado</td>
                <td style="font-size: 9px; text-align: right; width: 80px;"><?php echo number_format($valor_acumulado, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <th style="text-align: left; font-size: 9px;">Entregado Por</th>
                <th colspan="2" style="text-align: left; font-size: 9px;">Recibido Por</th>
                <td style="font-size: 10px; text-align: right;">Total Despachos</td>
                <td style="font-size: 9px; text-align: right;"><?php echo $total_despachos;?></td>
            </tr>
            <tr>
                <td>____________________________________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td colspan="2">______________________________________</td>
                <td style="font-size: 10px; text-align: right;">Total Cajas</td>
                <td style="font-size: 9px; text-align: right;"><?php echo $total_cajas?></td>
            </tr>
            <tr>
                <td style="font-size: 9px;">Cliente</td>
                <td colspan="2" style="font-size: 9px;">Auxiliar de Bodega</td>
                <td style="font-size: 10px; text-align: right;">Total Kilos</td>
                <td style="font-size: 9px; text-align: right;">0</td>
            </tr>
            <tr>
                <td style="font-size: 9px;"><strong>Conductor: </strong></td>
                <td colspan="2" style="text-align: right;">( &nbsp;&nbsp;&nbsp;&nbsp; )</td>
                <td style="font-size: 10px; text-align: right;">Total Estibas</td>
                <td style="font-size: 9px; text-align: right;">0</td>
            </tr>
        </table>
        <hr>
        <table style="margin: 0 auto;">
            <tr>
                <td colspan="5" style="text-align: left; font-size: 10px; width: 950px;">Elaborado Por</td>
            </tr>
            <tr>
                <td style="font-size: 9px;"><?php echo date('d-m-Y');?></td>
                <td colspan="2" style="font-size: 9px; text-align: center;">
                    * * * &nbsp; FIN DEL REPORTE &nbsp; * * *
                </td>
                <td colspan="2" style="font-size: 9px; text-align: right;"><?php echo date("H:i:s");?></td>
            </tr>
        </table>
    </div>

</body>

</html>

<?php
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->render();

header("Content-type: application/pdf");
header("Content-Disposition: inline; filename=documento.pdf");
//$dompdf->stream();
echo $dompdf->output();
?>