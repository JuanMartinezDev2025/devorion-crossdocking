<?php 

//include('../config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];

//Consultar todos
if($metodo=='GET'){
    //Si se mando un id quiere decir que se hara una busqueda individual
    if(isset($_GET['listado'])){
        $bulto = 'http://129.146.151.238/bultos/pedidos_open.php';
        echo file_get_contents($bulto);
    } 
    if(isset($_GET['documento'])){
        $doc = 'PH-4427';
        
        include("lib/nusoap.php");

        //url del webservice
        $wsdl="http://status.solistica.com/Status/adespachos_documentos.aspx?wsdl";
      
        //instanciando un nuevo objeto cliente para consumir el webservice
        $client=new nusoap_client($wsdl,'wsdl');

        // parametros a pasar al metodo
        $parameters=array("Nit"=>"8300464113",
                          "Usuario"=>"WSPHAREX",
                          "Clave"=>"PHAREX%20/21#",
                          "Documento"=>'TB-5100'
                        );
        
        
            //invocamos al metodo
            $resultado = $client->call('DESPACHOS_DOCUMENTOS', $parameters);
            var_dump($resultado);
    }
    
}



 ?>