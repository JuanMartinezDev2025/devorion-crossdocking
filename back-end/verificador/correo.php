<?php
include('../../config/database.php');
//include '../back-end/verificador/procesar_verificador.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/PHPMailer.php'; 
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/phpmailer/phpmailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    // Configuración del servidor
    $mail->isSMTP();
    $mail->Host       = 'smtp.office365.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'andres.rivera@colompack.com'; 
    $mail->Password   = 'Colompack2019'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recibir lista de datos
    $input = json_decode(file_get_contents("php://input"), true);
    $data = $input['datos'];
    $NOMBRE_CLIENTE = htmlspecialchars($data[0]['NOMBRE']);
    $CODDIV = htmlspecialchars($data[0]['CODDIV']);


    // Consulta los correos según  la división 
    $select_div = mysqli_query($mysqli, "SELECT correo FROM `usuarios` WHERE CONCAT(',', division, ',') LIKE '%,{$CODDIV},%'");
    $lista_correo = mysqli_fetch_all($select_div, MYSQLI_ASSOC);

    // Configuración del correo
    $mail->setFrom('andres.rivera@colompack.com', 'Andres Camilo Rivera');
    foreach ($lista_correo as $linea) {
        $mail->addAddress($linea['correo'], '');
    }

    // $mail->addAddress('diego.lozano@logismart.com.co', '');
    // $mail->addAddress('danny.lopez@logismart.com.co', '');
    // $mail->addAddress('cristian.rincon@pharex.co', '');
    // $mail->addAddress('andres.rivera@logismart.com.co', '');

    // Asunto
    $mail->isHTML(true);
    $mail->Subject = 'Confirmacion de cargue de pedido ';
    
    //  Dibujar tabla en el correo
    $tablaPedidos = "
    <br>
    <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>
        <thead>
            <tr>
                <th>Número de pedido</th>
                <th>Dirección</th>
                <th>Destinatario</th>
                <th>Artículo</th>
                <th>Lote</th>
                <th>Cantidad</th>
                <th>Division</th>
            </tr>
        </thead>
    <tbody>";
    foreach ($data as $linea) {
        $tablaPedidos .= 
        "<tr>
            <td>" . htmlspecialchars($linea['NRO_PEDIDO']) . "</td>
            <td>" . htmlspecialchars($linea['DIRECCION_DEST']) . "</td>
            <td>" . htmlspecialchars($linea['NOMBRE_DEST']) . "</td>
            <td>" . htmlspecialchars($linea['CODIGO_ARTICULO']) . "</td>
            <td>" . htmlspecialchars($linea['NRO_LOTE']) . "</td>
            <td>" . htmlspecialchars($linea['CANTIDAD']) . "</td>
            <td>" . htmlspecialchars($linea['CODDIV']) . "</td>
        </tr>";
    }
    $tablaPedidos .= "</tbody></table>";


    // Cuerpo del mensaje
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);
    $mail->addEmbeddedImage('C:/xampp/htdocs/devorion/back-end/verificador/notifica/Logo_Pharex.png', 'logoPharex');
    $mail->Body = '
        Estimado Analista,<br><br>
        Se le informa que se han cargado pedidos mediante el verificador del cliente <strong>' . $NOMBRE_CLIENTE . '</strong>.<br><br>
        A continuación, se detallan los pedidos cargados:<br>' 
        . $tablaPedidos .
        '<br><br> 
        Cordialmente,<br><br>
        <img src="cid:logoPharex" alt="Pharex Logo" style="width: 300px;"><br>
        
        ';

    // Envío del correo
    $mail->send();

} catch (Exception $e) {
    echo "Error al enviar el correo: {$mail->ErrorInfo}";
}

?>