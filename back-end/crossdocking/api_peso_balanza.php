<?php
ini_set('display_errors', 1);
header('Content-Type: application/json');

$logFile = '../../log_balanzas/ultimo_peso.log';
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET' && isset($_GET['balanza']) && $_GET['balanza'] == 1) {
    $ultimoPeso = '0.00';

    if (file_exists($logFile)) {
        $peso = trim(file_get_contents($logFile));
        if (is_numeric($peso)) {
            $ultimoPeso = $peso;
        }
    }

    echo json_encode(['peso' => $ultimoPeso]);
}
?>
