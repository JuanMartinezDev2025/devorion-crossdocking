<?php
ini_set('display_errors', 1);
include "../../config/database.php";
date_default_timezone_set('America/Bogota');

$filename = "Relacion de Despacho.xls";
header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=" . $filename);

$ruta = $_GET['ruta'];
$organizacion = $_GET['agencia'];
$id_ruta_cab = $_GET['id_ruta'];
// echo $ruta.' - '.$organizacion; exit();
$valor_acumulado = 0;
$total_despachos = 0;
$total_cajas = 0;
$total_estibas = 0;

// funciones para alimentacion de tabla
function consul_pedidos($mysqli, $ruta, $id_ruta_cab)
{
    $sql = "SELECT
    DISTINCT bultos_pedido_cab.`cod_pedido`,
    bultos_pedido_cab.`cliente`,
    bultos_pedido_cab.`agencia`,
    bultos_pedido_cab.`direccion`,
    bultos_pedido_cab.`bodega`,
    bultos_pedido_cab.`fecha_lectura`,
    bultos_pedido_cab.`fecha_cierre`,
    bultos_pedido_cab.`fecha_integracion`,
    bultos_pedido_cab.`cajas_sistema`,
    bultos_pedido_cab.`cajas_fisica`,
    bultos_pedido_cab.`observacion_cierre`,
    bultos_pedido_cab.`confirmacion_pedido`,
    bultos_pedido_cab.`ver_masivo`,
    bultos_pedido_cab.`division`,
    bultos_pedido_cab.`poblacion`,
    bultos_pedido_cab.`importe`,
    bultos_pedido_cab.`fecha_pedido`,
    bultos_pedido_cab.`observaciones`,
    bultos_pedido_cab.`valor_declarado`,
    bultos_pedido_cab.`reser3`,
    bultos_rutas_agencias_pedidos_lin.pedido,
    bultos_rutas_agencias_pedidos_lin.remesa,
    bultos_rutas_agencias_pedidos_lin.fecha_insert,
    bultos_calcu_cajas.`s`,
    bultos_calcu_cajas.`f`,
    bultos_calcu_cajas.`e`,
    bultos_calcu_cajas.`ecoflex6`,
    bultos_calcu_cajas.`ecoflex15`,
    bultos_calcu_cajas.`ecoflex30`
FROM bultos_rutas_agencias_pedidos_lin
INNER JOIN bultos_pedido_cab 
    ON bultos_pedido_cab.remesa COLLATE utf8mb4_general_ci = bultos_rutas_agencias_pedidos_lin.remesa COLLATE utf8mb4_general_ci
INNER JOIN bultos_calcu_cajas 
    ON bultos_pedido_cab.remesa COLLATE utf8mb4_general_ci = bultos_calcu_cajas.remesa COLLATE utf8mb4_general_ci
WHERE 
    bultos_rutas_agencias_pedidos_lin.ruta COLLATE utf8mb4_general_ci = '$ruta'
    AND bultos_rutas_agencias_pedidos_lin.id_ruta_cab = '$id_ruta_cab'";

    $result = $mysqli->query($sql);
    $resultarray = array();
    foreach ($result as $key) {
        $resultarray[] = $key;
    }

    return $resultarray;
}

// require_once '../../lib/dompdf_nightly/dompdf/autoload.inc.php';

// use Dompdf\Dompdf;

// $dompdf = new Dompdf();
// $dompdf->set_option('dpi', 90);
// $dompdf->setPaper('A4', 'landscape');

// ob_start();
?>
<!DOCTYPE html>
<html lang="es">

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

    <table border="1">
        <tr>
            <td style="border-right: none;">
                <img src="Logo1.png" width="auto" height="80px">
            </td>
            <td style="width: 30px;" align="center">
                <p style="word-break: break-word;">Proceso Operaciones <br> Transporte</p>
            </td>
            <td colspan="2" align="center">
                Versión 0
            </td>
            <td colspan="11" rowspan="2" align="center">
                <h1 style="font-size: 50px;">RELACION DE DESPACHO</h1>
            </td>
            <td colspan="2" rowspan="2">
                <img src="Logo2.png" width="auto" height="50px">
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">Codigo:</td>
            <td colspan="2" align="center">
                <p>Pagina</p>
                <p>1 de _</p>
            </td>
        </tr>
        <tr>
            <td colspan="2">Transportadora: <?php echo $organizacion ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; width: 100px;">Fecha Servicio</th>
            <th style="padding: 10px; width: 100px;">Ruta</th>
            <th style="padding: 10px; width: 100px;">Placa</th>
            <th style="padding: 10px; width: 100px;">Laboratorio</th>
            <th style="padding: 10px; width: 100px;">Pedido</th>
            <th style="padding: 10px; width: 100px;">Destinatario</th>
            <th style="padding: 10px; width: 100px;">Ciudad</th>
            <th style="padding: 10px; width: 100px;">Direccion</th>
            <th style="padding: 10px; width: 200px;">Total Cajas Secas</th>
            <th style="padding: 10px; width: 100px;">Total Ecoflex</th>
            <th style="padding: 10px; width: 100px;">Ecoflex 6 lts</th>
            <th style="padding: 10px; width: 100px;">Ecoflex 15 lts</th>
            <th style="padding: 10px; width: 100px;">Ecoflex 30 lts</th>
            <th style="padding: 10px; width: 40px;">Total Convencional</th>
            <th style="padding: 10px; width: 100px;">Total Cajas Despachadas</th>
            <th style="padding: 10px; width: 100px;">Cedi</th>
            <th style="padding: 10px; width: 100px;">Comentarios</th>
        </tr>

        <?php
        $consul_pedidos = consul_pedidos($mysqli, $ruta, $id_ruta_cab);
        $total_pedidos = count($consul_pedidos);
        $total_cajas = 0;
        $total_neveras = 0;
        $total_ecoflex = 0;
        $sello = '';
        // $total_devoluciones

        foreach ($consul_pedidos as $key) {
            
            $total_cajas += $key['cajas_fisica'];
            $total_neveras += $key['f'];
            $total_ecoflex += $key['e'];
            
            $r = explode("?", $key['observacion_cierre']);
            if (count($r) > 1) {
                $observaciones = $r[0];
                $ruta_nom = $r[1];
            } else {
                $observaciones = '';
                $ruta_nom = '';
            }
            
            $div = $key['division'];
            
            $datos_ruta = mysqli_query($mysqli, "SELECT * FROM `bultos_rutas_agencias_pedidos_cab` WHERE ruta='$ruta' and agencia='$organizacion' AND estado='1'") or die('Error en la consulta' . mysqli_error($mysqli));
            $datos_ruta = mysqli_fetch_array($datos_ruta);
            // var_dump($datos_ruta); exit();
            
            $querydv = mysqli_query($mysqli, "SELECT * FROM `divisiones_ip6` WHERE CODDIV='$div'") or die('Error en la consulta' . mysqli_error($mysqli));
            $rowdv = mysqli_fetch_array($querydv);

            $sello=$datos_ruta['num_sello'];
        ?>
            <tr>
                <td><?php echo $datos_ruta['fecha_servicio'] ?></td>
                <td><?php echo $ruta_nom ?></td>
                <td><?php echo $datos_ruta['vehiculo'] ?></td>
                <td><?php echo (isset($rowdv['DESDIV']) ? $rowdv['DESDIV'] : '') ?></td>
                <td><?php echo $key['cod_pedido']; ?></td>
                <td><?php echo $key['cliente']; ?></td>
                <td><?php echo $key['poblacion']; ?></td>
                <td><?php echo $key['direccion']; ?></td>
                <td><?php echo $key['s']; ?></td>
                <td><?php echo $key['e']; ?></td>
                <td><?php echo (isset($key['ecoflex6']) ? $key['ecoflex6'] : '') ?></td>
                <td><?php echo (isset($key['ecoflex15']) ? $key['ecoflex15'] : '') ?></td>
                <td><?php echo (isset($key['ecoflex30']) ? $key['ecoflex30'] : '') ?></td>
                <td><?php echo $key['f']; ?></td>
                <td><?php echo $key['cajas_fisica']; ?></td>
                <td><?php echo $key['bodega']; ?></td>
                <td><?php echo $observaciones; ?></td>
            </tr>
        <?php } ?>
        <tr>
            <td style="border-bottom: none; border-right: none;">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4" style="border: none;" align="center"></td>
            <td colspan="3" style="border: none;"></td>
            <td colspan="4" style="border: none;" align="center"></td>
            <td colspan="2" style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Pedidos</th>
            <td align="center"><?php echo $total_pedidos ?></td>
        </tr>
        <tr>
            <td colspan="4" style="border-left: none; border-right: none; border-bottom: none;" align="center">DESPACHO REALIZADO POR:</td>
            <td colspan="3" style="border: none;"></td>
            <td colspan="4" style="border-left: none; border-right: none; border-bottom: none;" align="center">DOCUMENTOS RECIBIDOS POR:</td>
            <td colspan="2" style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Cajas</th>
            <td align="center"><?php echo $total_cajas ?></td>
        </tr>
        <tr>
            <td colspan="13" style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Neveras</th>
            <td align="center"><?php echo $total_neveras ?></td>
        </tr>
        <tr>
            <td colspan="5" style="border: none;"></td>
            <td colspan="7" rowspan="5" style="text-align: start; vertical-align: top;"><strong>OBSERVACIONES:</strong></td>
            <td style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Ecoflex</th>
            <td align="center"><?php echo $total_ecoflex ?></td>
        </tr>
        <tr>
            <td colspan="5" style="border: none;"></td>
            <td style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Devoluciones</th>
            <td align="center">0</td>
        </tr>
        <tr>
            <td colspan="4" style="border-top: 1px solid; border-bottom: none; border-left: none; border-right: none;"></td>
            <td style="border: none;"></td>
            <td style="border: none;"></td>
            <th align="center" style="padding: 10px;">Total <br> Reprogramaciones</th>
            <td align="center">0</td>
        </tr>
        <tr>
            <td colspan="4" style="border: none;" align="center">FIRMA TRANSPORTADOR:</td>
            <td style="border: none;"></td>
        </tr>
        <tr>
            <td colspan="5" style="border: none;"></td>
            <td style="border: none;"></td>
            <th style="width: 20px;">
                <p style="word-break: break-word; align-items: self-start;">No. SELLO/PRECINTO <br> SEGURIDAD</p>
            </th>
            <td align="center"><?php echo $sello?></td>
        </tr>
        <tr>
            <td colspan="5" style="border: none;"></td>
        </tr>
    </table>

</body>

</html>

<?php
// $html = ob_get_clean();
// $dompdf->loadHtml($html);
// $dompdf->render();

// header("Content-type: application/pdf");
// header("Content-Disposition: inline; filename=documento.pdf");
// //$dompdf->stream();
// echo $dompdf->output();
?>