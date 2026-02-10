<?php

$curl = curl_init();
$posData = $_POST['datos'];
curl_setopt_array($curl, array(
  CURLOPT_URL => 'http://129.146.161.23:9002/api/orders/createOrder',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>$posData,
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6NywianRpIjoiODExNzA2NDktNjUzOS00OGVjLTk2ZGUtYjg3ODY2NjkxZTMyIiwiZXhwIjoxNzc5NTA2NTI1fQ.9f-UNvYtuT9gqJ3xJNwHk_McseSHCkKKLJrE3KLN4Qg',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
