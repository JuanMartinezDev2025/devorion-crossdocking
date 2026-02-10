<?php


require_once('../html2pdf.class.php');
// get the HTML
 ob_start();
 include(dirname('__FILE__').'/res/ver_acta.php');
$content = ob_get_clean();

try
{
    // init HTML2PDF array(51, 25)
    $html2pdf = new HTML2PDF('P','A4','es');
    // display the full page
    //$html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->pdf->SetTitle('Acta');
    // convert
    $html2pdf->writeHTML($content, isset($_GET['vuehtml']));
    // send the PDF
    $html2pdf->Output('Acta.pdf');
}
catch(HTML2PDF_exception $e) {
    echo $e;
    exit;
}
