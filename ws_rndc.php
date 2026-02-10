<?php
 
// ini_set("xdebug.var_display_max_children", '-1');
// ini_set("xdebug.var_display_max_data", '-1');
// ini_set("xdebug.var_display_max_depth", '-1');
 

// // var_dump($client->__getFunctions());
// // var_dump($client->__getTypes());
 
// $Request = '<?xml version="1.0" encoding="UTF-8"
//             <root>
//               <acceso>
//                   <username>DESPACHOS@2450</username>
//                   <password>Gerente123</password>
//               </acceso>
//               <solicitud>
//                   <tipo>1</tipo>
//                   <procesoid>11</procesoid>
//               </solicitud>
//               <variables>
//                   <NUMNITEMPRESATRANSPORTE>8300464113</NUMNITEMPRESATRANSPORTE>
//                   <CODTIPOIDTERCERO>C</CODTIPOIDTERCERO>
//                   <NUMIDTERCERO>78616565</NUMIDTERCERO>
//                   <NOMIDTERCERO>JUAN</NOMIDTERCERO>
//                   <PRIMERAPELLIDOIDTERCERO>PEREZ</PRIMERAPELLIDOIDTERCERO>
//                   <SEGUNDOAPELLIDOIDTERCERO>SILVA</SEGUNDOAPELLIDOIDTERCERO>
//                   <NUMTELEFONOCONTACTO>2567128</NUMTELEFONOCONTACTO>
//                   <NOMENCLATURADIRECCION>CARRERA 17#88-28</NOMENCLATURADIRECCION>
//                   <CODMUNICIPIORNDC>11001000</CODMUNICIPIORNDC>
//                   <CODCATEGORIALICENCIACONDUCCION>6</CODCATEGORIALICENCIACONDUCCION>
//                   <NUMLICENCIACONDUCCION>110013973658</NUMLICENCIACONDUCCION>
//                   <FECHAVENCIMIENTOLICENCIA>31/12/2024</FECHAVENCIMIENTOLICENCIA>
//               </variables>
//             </root>';
 

// //var_dump($client->__getLastRequest());

// try {
//     $client = new SoapClient("http://plc.mintransporte.gov.co:8080/wsdl/IBPMServices", array('trace'=>1, 'encoding'=>'UTF-8'));
//         var_dump($client->AtenderMensajeRNDC($Request));
//     } catch (Exception $e) {
//         echo "<h2>Exception Error!</h2>";
//         echo $e->getMessage();
//     } 
 
    $wsdl = file_get_contents("http://plc.mintransporte.gov.co:8080/wsdl/IBPMServices");
    echo $wsdl;
 
?>