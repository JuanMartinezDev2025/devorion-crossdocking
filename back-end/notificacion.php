<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$proceso=$_GET['p'];
$resultado = $_GET['r'];
$msg = $_GET['m'];
$bodyHTML = '<html>
<head>
<title>HTML</title>
</head>
<body>
<h2>Proceso de integracion -> '.$proceso.'</h2>
<p>El resultado del proceso es: '.$resultado.'</p>
<p>El mensaje del proceso es: '.$msg.'</p>
</body>
</html>';
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.office365.com'; // Servidor SMTP de Outlook
$mail->SMTPAuth = true;
$mail->Username = 'andres.rivera@colompack.com'; // Tu direcci贸n de correo electr贸nico de Outlook
$mail->Password = 'Colompack2019'; // Tu contrase帽a de Outlook
$mail->SMTPSecure = 'tls'; // O 'ssl' si prefieres SSL
$mail->Port = 587; // Puerto SMTP de Outlook

// Configurar el remitente y el destinatario
$mail->setFrom('andres.rivera@colompack.com', 'Notificacion de Proceso');

$cp = substr($proceso,0,7);;
if($cp == 'Entrada'){
    $mail->addAddress('auxiliar.inventarios@cosmetika.com.co','Auxiliar');
    $mail->addAddress('jefealmacen@cosmetika.com.co','Jefe Almacen');
    $mail->addAddress('karen.montenegro@puig.com','Karen Montenegro');
}
if($cp == 'Entrega'){
    $mail->addAddress('jefealmacen@cosmetika.com.co','Jefe Almacen');
    $mail->addAddress('karen.montenegro@puig.com','Karen Montenegro');
    $mail->addAddress('despachos@cosmetika.com.co','Despachos');
}
if($cp == 'Solicit'){
    $mail->addAddress('jefealmacen@cosmetika.com.co','Jefe Almacen');
    $mail->addAddress('karen.montenegro@puig.com','Karen Montenegro');
    $mail->addAddress('despachos@cosmetika.com.co','Despachos');
    $mail->addAddress('auxiliar.inventarios@cosmetika.com.co','Auxiliar');
    $mail->addAddress('operativo.ecommerce@cosmetika.com.co','Ecomerce');
}
$mail->addAddress('andres.rivera@colompack.com','Andres Camilo Rivera');
$mail->addAddress('andry.manjarrez@pharex.co','Andry Manjarrez');
$mail->addAddress('jhon.suarez@pharex.co','Jhon Suarez');

$mail->Subject = $proceso;
$mail->Body = $bodyHTML;
$mail->isHTML(true);
$mail->CharSet = "UTF-8";
$mail->send();  


