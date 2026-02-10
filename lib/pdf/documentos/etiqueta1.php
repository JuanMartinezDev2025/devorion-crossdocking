<?php
$ana1=''; $ana2=''; $ana3='';
$pro = $_POST['producto'];
$cod = $_POST['codigo'];
$cli = $_POST['cliente'];
$lot = $_POST['lote'];
$temp = $_POST['temp'];
$hr = $_POST['hr'];
$tiempoe = $_POST['tiempo_est'];
$ana = $_POST['analisis'];
if($ana == 1){$ana1 = "X";}
if($ana == 2){$ana2 = "X";}
if($ana == 3){$ana3 = "X";}

$tiempo = $_POST['tiempo'];
$fec_ingreso =  date("d/m/Y", strtotime($_POST['fec_ingreso'])); 
$fec_salida = date("d/m/Y", strtotime($_POST['fec_salida']));

require_once('../html2pdf.class.php');
// get the HTML
 ob_start();
 include(dirname('__FILE__').'/res/etiqueta1.php');
$content = ob_get_clean();

try
{
    // init HTML2PDF array(51, 25)
    $html2pdf = new HTML2PDF('L', array(60, 40), 'es', true, 'UTF-8', array(0, 0, 0, 0));
    // display the full page
    //$html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->pdf->SetTitle('Etiqueta de Articulo');
    // convert
    $html2pdf->writeHTML($content, isset($_GET['vuehtml']));
    // send the PDF
    $html2pdf->Output('Etiqueta.pdf');
}
catch(HTML2PDF_exception $e) {
    echo $e;
    exit;
}
