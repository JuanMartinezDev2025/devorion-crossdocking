<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://clientes.tcc.com.co:4043/api/clientes/remesas/grabardespacho7',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "despacho": {
        "clave": "BOGPHAREXSA0502",
        "unidadnegocio": 2,
        "fechadespacho": "2024-02-06",
        "cuentaremitente": "5884400",
        "numeroremesa": 533720002,
        "tipoidentificacionremitente": "",
        "razonsocialremitente": "PHAREX SA",
        "ciudadorigen": "11001000",
        "tipoidentificaciondestinatario": "",
        "razonsocialdestinatario": "SOLINSA G.C SAS ",
        "direcciondestinatario": "CL 52 47 42 P 32",
        "ciudaddestinatario": "11001000",
        "unidad": [
            {
                "tipounidad": "TIPO_UND_PAQ",
                "cantidadunidades": "1",
                "kilosreales": "1",
                "pesovolumen": "1",
                "valormercancia": "2000"
            }
        ],
        "documentoreferencia": [
            {
                "tipodocumento": "FA",
                "numerodocumento": "DEMO-2",
                "fechadocumento": "2024-01-05"
            }
        ]
    }
}',
  CURLOPT_HTTPHEADER => array(
    'AccessToken: BOGPHAREXSA0502',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
if($response === false)
{
    echo 'Curl error: ' . curl_error($curl);
    exit();
}
curl_close($curl);
var_dump($response);

exit();


$result = json_decode($response);
$result_array = (array) $result; 
$estado = $result_array['respuesta'];
$msg = $result_array['mensaje'];

echo '<br>'.$msg;


