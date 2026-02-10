<?php
date_default_timezone_set('America/Bogota');
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();

if ($metodo == 'GET') {

    if (isset($_GET['consul_data'])) {
        $url = "http://129.146.161.23/devorion/informes/datos.json";
        echo $data = file_get_contents($url);
    }
}
