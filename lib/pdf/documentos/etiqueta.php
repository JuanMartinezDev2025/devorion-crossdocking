<?php
$server   = "localhost";
$username = "systemso_usuario";
$password = "Rivera2020*";
$database = "systemso_sysreports";
$mysqli = new mysqli($server, $username, $password, $database);

$orden = $_POST['orden'];
$cant = $_POST['canti'];
$fv = $_POST['fv'];

$query = mysqli_query($mysqli,"SELECT c.nombre_cliente, a.articulo, o.lote, a.presentacion FROM orden_fechas of, ordenes o, clientes c, articulos a WHERE nro_of_ee=$orden AND of.id_orden=o.id_orden AND o.cliente=c.id_cliente AND o.articulo=a.id_articulo");
$row = mysqli_fetch_array($query);
$cliente = $row['nombre_cliente'];
$articulo = $row['articulo'];
$lote = $row['lote'];
$pres = $row['presentacion'];
	require_once('../html2pdf.class.php');
    // get the HTML
     ob_start();
     include(dirname('__FILE__').'/res/etiqueta.php');
    $content = ob_get_clean();

    try
    {
        // init HTML2PDF array(51, 25)
        $html2pdf = new HTML2PDF('P', array(100.2, 90.8), 'es', true, 'UTF-8', array(0, 0, 0, 0));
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
