<?php
date_default_timezone_set('America/Bogota');
include('../config/database.php');
$metodo=$_SERVER['REQUEST_METHOD'];

if($metodo=='GET'){
    //Pedidos
    if(isset($_GET['codped'])){
        $p=$_GET['codped'];
        $url_pedido = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?cod_pedido='.$p;
        $data_pedido = file_get_contents($url_pedido);
        echo $data_pedido;
    }
    if(isset($_GET['pedidos'])){
        $url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?lista_pedidos=0';
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){ $p=$pedido['pedido'];
            $btn='<a href="#" onclick="reintentar_ped(\''.$p.'\')" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>';
            $json[] = array(
                'pedido' => $pedido['pedido'],
                'articulo' => $pedido['articulo'],
                'lote' => $pedido['lote'],
                'unidad' => $pedido['unidad'],
                'cant' => $pedido['cantidad'],
                'fecha_d' => $pedido['fecha_d'],
                'hora_d' => $pedido['hora_d'],
                'fecha_t' => $pedido['fecha_t'],
                'hora_t' => $pedido['hora_t'],
                'msg' => $pedido['response'],
                'bloq' => $pedido['bloqueos'],
                'areas' => $pedido['areasal'],
                'codmov' => $pedido['codmov'],
                'btn' => $btn
            );
        }
        $jsonstring = json_encode($json);
        echo $jsonstring; 
    }
    
    //Recepcion
    if(isset($_GET['codrec'])){
        $p=$_GET['codrec'];
        $url_pedido = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?cod_recep='.$p;
        $data_pedido = file_get_contents($url_pedido);
        echo $data_pedido;
    }
    if(isset($_GET['recepcion'])){
        $url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?lista_recepciones=0';
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){ $p=$pedido['recepcion'];
            $btn='<a href="#" onclick="reintentar_rec('.$p.')" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>';
            $json[] = array(
                'recepcion' => $pedido['recepcion'],
                'cod_orec' => $pedido['cod_orec'],
                'tipo' => $pedido['tipo'],
                'albprove' => $pedido['albprove'],
                'seclin' => $pedido['seclin'],
                'articulo' => $pedido['articulo'],
                'unidad' => $pedido['unidad'],
                'cantidad' => $pedido['cantidad'],
                'lote' => $pedido['lote'],
                'msg' => $pedido['response'],
                'btn' => $btn
            );
        }
        $jsonstring = json_encode($json);
        echo $jsonstring; 
    }
    
    //Movimientos
    if(isset($_GET['codmov'])){
        $p=$_GET['codmov'];
        $url_pedido = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?cod_mov='.$p;
        $data_pedido = file_get_contents($url_pedido);
        echo $data_pedido;
    }
    if(isset($_GET['movimiento'])){
        $mv=$_GET['movimiento'];
        $url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?lista_movimientos='.$mv;
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){ $p=$pedido['codmov'];
            $btn='<a href="#" onclick="reintentar_mov('.$p.')" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>';
            $json[] = array(
                'codmov' => $pedido['codmov'],
                'dirmov' => $pedido['dirmov'],
                'tipo' => $pedido['tipo'],
                'areaorigen' => $pedido['areaorigen'],
                'areadestino' => $pedido['areadestino'],
                'concepto' => $pedido['concepto'],
                'articulo' => $pedido['articulo'],
                'unidad' => $pedido['unidad'],
                'cantidad' => $pedido['cantidad'],
                'lote' => $pedido['lote'],
                'fecha' => $pedido['fecha'],
                'msg' => $pedido['response'],
                'btn' => $btn
            );
        }
        $jsonstring = json_encode($json);
        echo $jsonstring; 
    }
     //Devolucion
    if(isset($_GET['coddev'])){
        $p=$_GET['coddev'];
        $url_pedido = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?cod_dev='.$p;
        $data_pedido = file_get_contents($url_pedido);
        echo $data_pedido;
    }
    if(isset($_GET['devoluciones'])){
        $url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_integracion.php?devoluciones=0';
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){ 
            if($pedido['tipo']=='DEV'){
                $p=$pedido['recepcion'];
                $btn='<a href="#" onclick="reintentar_dev('.$p.')" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>';
                $json[] = array(
                    'recepcion' => $pedido['recepcion'],
                    'cod_orec' => $pedido['cod_orec'],
                    'tipo' => $pedido['tipo'],
                    'albprove' => $pedido['albprove'],
                    'seclin' => $pedido['seclin'],
                    'articulo' => $pedido['articulo'],
                    'unidad' => $pedido['unidad'],
                    'cantidad' => $pedido['cantidad'],
                    'lote' => $pedido['lote'],
                    'msg' => $pedido['response'],
    				'cliente' => $pedido['cliente'],
    				'causal' => $pedido['causal'],
                    'btn' => $btn
                );
            }
        }
        $jsonstring = json_encode($json);
        echo $jsonstring; 
    }
    
    //Stock 
    if(isset($_GET['stock'])){
        $url_pedidos = 'http://129.146.161.23/BackEnd_Orion/monitor_stock.php';
        $data_pedidos = file_get_contents($url_pedidos);
        $pedidos = json_decode($data_pedidos,true);
        $json = array(); 
        foreach ($pedidos as $pedido){
            $json[] = array(
                'codigo' => $pedido['articulo'],
                'nombre' => $pedido['nombre'],
                'lote' => $pedido['lote'],
                'bodega' => $pedido['bodega'],
                'canp' => $pedido['cant_percos'],
                'cani' => $pedido['cant_ip6']
            );
        }
        $jsonstring = json_encode($json);
        echo $jsonstring; 
    }
}


        

        