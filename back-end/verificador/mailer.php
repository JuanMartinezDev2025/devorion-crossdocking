<?php
ini_set('display_errors', 1);
session_start();
date_default_timezone_set('America/Bogota');
include('../../config/database.php');
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
require '../../lib/PHPMailer/Exception.php';
require '../../lib/PHPMailer/PHPMailer.php';
require '../../lib/PHPMailer/SMTP.php';
 
$datos = isset($_POST['datos']) ? $_POST['datos'] : [];

$tableRows = '';
foreach ($datos as $fila) {
    $tableRows .= '<tr>';
    $tableRows .= '<td>' . htmlspecialchars($fila[1]) . '</td>'; // NIT
    $tableRows .= '<td>' . htmlspecialchars($fila[3]) . '</td>'; // Número de pedido
    $tableRows .= '<td>' . htmlspecialchars($fila[5]) . '</td>'; // Ciudad destinatario
    $tableRows .= '<td>' . htmlspecialchars($fila[9]) . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($fila[10]) . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($fila[12]) . '</td>';
    
    $tableRows .= '</tr>';
}


 
$mail = new PHPMailer(true);

$text_message = '
<!DOCTYPE html
PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns:v="urn:schemas-microsoft-com:vml">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;" />
<!--[if !mso]--><!-- -->
<link href="https://fonts.googleapis.com/css?family=Work+Sans:300,400,500,600,700" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Quicksand:300,400,700" rel="stylesheet">
<!-- <![endif]-->
<title>PlannerPack</title>

<style type="text/css">
    body {
        width: 100%;
        background-color: #ffffff;
        margin: 0;
        padding: 0;
        -webkit-font-smoothing: antialiased;
        mso-margin-top-alt: 0px;
        mso-margin-bottom-alt: 0px;
        mso-padding-alt: 0px 0px 0px 0px;
    }

    p,
    h1,
    h2,
    h3,
    h4 {
        margin-top: 0;
        margin-bottom: 0;
        padding-top: 0;
        padding-bottom: 0;
    }

    span.preheader {
        display: none;
        font-size: 1px;
    }

    html {
        width: 100%;
    }

    table {
        font-size: 10px;
        border: 0;
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
        font-family: Arial, Helvetica, sans-serif;
        text-align: center;
        
    }

    th, td {
        padding: 4px;
        border: 1px solid black;
        border-collapse: collapse;
    }

    /* ----------- responsivity ----------- */

    @media only screen and (max-width: 640px) {

        /*------ top header ------ */
        .main-header {
            font-size: 20px !important;
        }

        .main-section-header {
            font-size: 28px !important;
        }

        .show {
            display: block !important;
        }

        .hide {
            display: none !important;
        }

        .align-center {
            text-align: center !important;
        }

        .no-bg {
            background: none !important;
        }

        /*----- main image -------*/
        .main-image img {
            width: 440px !important;
            height: auto !important;
        }

        /* ====== divider ====== */
        .divider img {
            width: 440px !important;
        }

        /*-------- container --------*/
        .container590 {
            width: 440px !important;
        }

        .container580 {
            width: 400px !important;
        }

        .main-button {
            width: 220px !important;
        }

        /*-------- secions ----------*/
        .section-img img {
            width: 320px !important;
            height: auto !important;
        }

        .team-img img {
            width: 100% !important;
            height: auto !important;
        }
    }

    @media only screen and (max-width: 479px) {

        /*------ top header ------ */
        .main-header {
            font-size: 18px !important;
        }

        .main-section-header {
            font-size: 26px !important;
        }

        /* ====== divider ====== */
        .divider img {
            width: 280px !important;
        }

        /*-------- container --------*/
        .container590 {
            width: 280px !important;
        }

        .container590 {
            width: 280px !important;
        }

        .container580 {
            width: 260px !important;
        }

        /*-------- secions ----------*/
        .section-img img {
            width: 280px !important;
            height: auto !important;
        }
    }
</style>

</head>

<body>
<!-- header -->

<!-- end header -->

<br>
<br>

<div width="100%" class="container590">
    <div style="margin-right: 10%; margin-left: 10%;">

        <strong style="font-family: Calibri, sans-serif; line-height: 24px; font-size: 20px;">Buen dia,</strong>

        <br>
        <br>

        <p style="font-family: Calibri, sans-serif; line-height: 24px; font-size: 15px;">
            Se genero un nuevo pedido de manera exitosa
        </p>
        
        <table>
            <thead>
                <tr>
                    <th>NIT</th>
                    <th>Nro Pedido</th>
                    <th>Fecha Pedido</th>
                    <th>Nombre destinatario</th>
                    <th>Direccion destinatario</th>
                    <th>Ciudad destinatario</th>
                </tr>
            </thead>       
            <tbody>
                '. $tableRows .'       
            </tbody>
            
        </table>


        <br>


        <p style="font-family: Calibri, sans-serif; line-height: 24px; font-size: 15px;">
            Cualquier inquietud o novedad por favor comunicarse con el equipo de planeacion
        </p>

        <br>
        <br>

    </div>
</div>
</body>
</html>
';
 
 
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.office365.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'jose.maestre@logismart.com.co'; 
    $mail->Password   = 'Tuk52435'; // Cambia esto por tu contraseña
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
 
 
    // Información del correo
    $mail->setLanguage('es', '../lib/PHPMailer/language/');
    $mail->setFrom('jose.maestre@logismart.com.co', 'Planner Planeacion');
    $mail->addAddress('diego.lozano@logismart.com.co');
 
    // $email1 = explode(",", $consul_email[0]['correo']);
    // foreach ($email1 as $key) {

    // }
 
    // $email2 = explode(",", $consul_email[0]['cc']);
    // foreach ($email2 as $key2) {
    //     $mail->addCC($key2);
    // }
 
    // if ($tipo_notificacion == 'notificacion_cliente_terminacion_evento') {
    //     if ($consul_lista_fotos[0]['foto_1'] != '') {
    //         $mail->addAttachment('foto1.jpg');
    //     }
    //     if ($consul_lista_fotos[0]['foto_2'] != '') {
    //         $mail->addAttachment('foto2.jpg');
    //     }
    //     if ($consul_lista_fotos[0]['foto_3'] != '') {
    //         $mail->addAttachment('foto3.jpg');
    //     }
    //     if ($consul_lista_fotos[0]['foto_4'] != '') {
    //         $mail->addAttachment('foto4.jpg');
    //     }
    //     if ($consul_lista_fotos[0]['foto_5'] != '') {
    //         $mail->addAttachment('foto5.jpg');
    //     }
    // }
 
    $mail->Subject = 'Notificacion PlannerPack';
    $mail->Body = $text_message;
    $mail->AltBody = $text_message;
 
    // Envío del correo
    // var_dump($mail);
    $mail->send();
 
    echo 'El correo se envió correctamente.';
} catch (Exception $e) {
    echo 'Hubo un error al enviar el correo: ' . $mail->ErrorInfo;
}
 