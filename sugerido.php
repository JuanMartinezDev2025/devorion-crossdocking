<?php

$curl = curl_init();
$litraje = $_GET['l'];
$dane = $_GET['d'];
$url = 'http://129.146.161.23:9002/api/orionIntegration/getSuggestedSystem/'.$litraje.'/'.$dane;
curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6NywianRpIjoiODExNzA2NDktNjUzOS00OGVjLTk2ZGUtYjg3ODY2NjkxZTMyIiwiZXhwIjoxNzc5NTA2NTI1fQ.9f-UNvYtuT9gqJ3xJNwHk_McseSHCkKKLJrE3KLN4Qg'
  ),
));

$response = curl_exec($curl);
if (curl_errno($curl)) {
    echo 'Error en cURL: ' . curl_error($curl);
} else {
    echo $response;
}
curl_close($curl);
