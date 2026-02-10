<?php
include '../../../config/database.php';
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
    $tablaPedidos = '
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 13px; color: #333;">
        <thead style="background-color: #005baa; color: #ffffff;">
            <tr>
                <th style="border: 1px solid #ccc;">Número de pedido</th>
                <th style="border: 1px solid #ccc;">Número de líneas</th>
                <th style="border: 1px solid #ccc;">Dirección</th>
                <th style="border: 1px solid #ccc;">Destinatario</th>
                <th style="border: 1px solid #ccc;">División</th>
            </tr>
        </thead>
        <tbody>';
    // Agrupar por NRO_PEDIDO
$agrupados = [];

foreach ($data as $linea) {
    $pedido = $linea['NRO_PEDIDO'];
    
    if (!isset($agrupados[$pedido])) {
        $agrupados[$pedido] = [
            'NRO_PEDIDO' => $pedido,
            'DIRECCION_DEST' => $linea['DIRECCION_DEST'],
            'NOMBRE_DEST' => $linea['NOMBRE_DEST'],
            'CODDIV' => $linea['CODDIV'],
            'lineas' => 0
        ];
    }

    $agrupados[$pedido]['lineas'] += 1;
}


foreach ($agrupados as $linea) {
    $tablaPedidos .= '
    <tr style="background-color: #f9f9f9;">
    <td style="border: 1px solid #ccc;">' . htmlspecialchars($linea['NRO_PEDIDO']) . '</td>
    <td style="border: 1px solid #ccc;">' . htmlspecialchars($linea['lineas']) . '</td>
    <td style="border: 1px solid #ccc;">' . htmlspecialchars($linea['DIRECCION_DEST']) . '</td>
    <td style="border: 1px solid #ccc;">' . htmlspecialchars($linea['NOMBRE_DEST']) . '</td>
    <td style="border: 1px solid #ccc;">' . htmlspecialchars($linea['CODDIV']) . '</td>
</tr>';
}

   $tablaPedidos .= '
        </tbody>
    </table>';

    // Cuerpo del mensaje
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);
    $mail->addEmbeddedImage('C:/xampp/htdocs/devorion/back-end/verificador/notifica/Logo_Pharex.png', 'logoPharex');
    $mail->Body = '
    <div style="font-family: Arial, sans-serif; font-size: 14px;">
        <p>Estimado Analista,</p>
        <p>Se le informa que se han cargado pedidos mediante el verificador del cliente <strong>' . $NOMBRE_CLIENTE . '</strong>.</p>
        <p>A continuación, se detallan los pedidos cargados:</p>
        <div style="margin-top: 10px; margin-bottom: 20px;">' . $tablaPedidos . '</div>
        <p>Cordialmente,</p>
        <p><img src="cid:logoPharex" alt="Pharex Logo" style="width: 300px; display: block; margin-top: 10px;"></p>
    </div>';



    // Envío del correo
    $mail->send();

} catch (Exception $e) {
    echo "Error al enviar el correo: {$mail->ErrorInfo}";
}

?>