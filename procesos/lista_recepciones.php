<?php
date_default_timezone_set('America/Bogota');
$metodo=$_SERVER['REQUEST_METHOD'];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php'; 
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';
$mail = new PHPMailer(true);

if($metodo=='GET'){
    if(isset($_GET['enviar'])){
        $info = 'http://129.146.161.23/BackEnd_Orion/lista_recepciones.php?lista';
        $data = file_get_contents($info);
        $ordenes = json_decode($data,true);
        
        foreach ($ordenes as $orden){
            $cod_orden = $orden['codrecep'];
            $asunto = 'Informe Logistico - Orden '.$cod_orden;
            $file = 'http://129.146.161.23/BackEnd_Orion/reporte_logistico_recep.php?codrecep='.$cod_orden;
                    
            try {
                // Configuración del servidor
                $mail->isSMTP();
                $mail->Host       = 'smtp.office365.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'andres.rivera@colompack.com'; 
                $mail->Password   = 'Colompack2019'; // Cambia esto por tu contraseña
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Configuración del correo
                $mail->setFrom('andres.rivera@colompack.com', 'Andres Camilo Rivera');
                $mail->addAddress('jose.maestre@pharex.co', '');
                $mail->addAddress('cristian.rincon@pharex.co', '');
                $mail->isHTML(true);
                $mail->Subject = $asunto;
                $mail->Body    = 'Estimado Cliente,<br> Este correo contiene la informaci&oacute;n relacionada al informe logistico de la recepci&oacute;n '.$cod_orden .', para ver el informe por favor presione el siguiente bot&oacute;n <br><br><a href="'.$file.'" style="border: 1px solid #2e518b; padding: 10px; background-color: #2e518b; color: #ffffff; text-decoration: none; text-transform: uppercase;border-radius: 50px; ">Ver Informe</a><br><br> Cordialmente, <br><br> Pharex SA <br> Tu aliado en Log&iacute;stica Integral';

                // Envío del correo
                $mail->send();
                echo 'El correo se ha enviado correctamente<br>';
            } catch (Exception $e) {
                echo "Error al enviar el correo: {$mail->ErrorInfo}";
            }
            $update = 'http://129.146.161.23/BackEnd_Orion/lista_recepciones.php?codorden='.$cod_orden;
            $data = file_get_contents($update);
        }
    }
}
        