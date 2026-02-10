<?php

$ruta = explode("?", $_SERVER['REQUEST_URI']);
$m = $ruta[1];

if ($_SESSION['permisos_acceso'] == 'Bulto') {

    //Inicio
    if ($m == 'inicio') {
        include('view/bulto_verificar/view.html');
        include('view/bulto_verificar/confirma_lote.html');
        include('view/bulto_verificar/modal_alerta.html');
    }

    //Verificar Bulto
    if ($m == 'verficar_bulto') {
        include('view/bulto_verificar/view.html');
        include('view/bulto_verificar/confirma_lote.html');
        include('view/bulto_verificar/modal_alerta.html');
    }

    //Informes Bulto
    if ($m == 'informe_bulto') {
        include('view/informe_bulto/view.html');
        include('view/informe_bulto/modal_articulo.html');
    }

    //Reporte Errores por Bulto
    if ($m == 'reporte_error') {
        include('view/reporte_error/view.html');
    }
} elseif ($_SESSION['permisos_acceso'] == 'inventario') {

    if ($m == 'ingresa_toma') {
        include('view/inventarios/ingresa_toma.html');
    }
} elseif ($_SESSION['permisos_acceso'] == 'Cliente') {

    //Inicio
    if ($m == 'inicio') {
        include('view/consul_bulto/view.html');
    }

    //Inicio
    if ($m == 'consul_bulto') {
        include('view/consul_bulto/view.html');
    }
} elseif ($_SESSION['permisos_acceso'] == 'integraciones') {
    if ($_SESSION['username'] == 'cosmetika') {
        //Menu Integracion
        if ($m == 'integra_cosmetica') {
            include('view/integra_cosmetica/view.html');
        }

        if ($m == 'pedidos_internos') {
            include('view/pedidos_internos/view.html');
        }
    } else {
        if ($m == 'pedidos_percos') {
            include('view/pedidos_percos/view.html');
        }

        if ($m == 'recep_percos') {
            include('view/recep_percos/view.html');
        }

        if ($m == 'movimi_percos') {
            include('view/movimi_percos/view.html');
        }

        if ($m == 'devolu_percos') {
            include('view/devolu_percos/view.html');
        }
        if ($m == 'stock_percos') {
            include('view/monitores/stock.html');
        }
    }
} else {
    //Inicio
    if ($m == 'inicio') {
        include('view/inicio/view.html');
    }

    //Inventarios 
    if ($m == 'inventarios') {
        include('view/inventarios/view.html');
        include('view/inventarios/modal_asignar_operario.html');
    }

    if ($m == 'ingresa_toma') {
        include('view/inventarios/ingresa_toma.html');
    }

    //Logitrack----------------------------------------------
    if ($m == 'logitrack') {
        include('view/logitrack/view.html');
        include('view/logitrack/detalle_pedido.html');
    }
    //Solistica----------------------------------------------
    if ($m == 'solistica') {
        include('view/solistica/detalle_pedido.html');
        include('view/solistica/modal_conf_guia.html');
        include('view/solistica/view.html');
    }
    //Landfast----------------------------------------------
    if ($m == 'landfast') {
        include('view/landfast/view.html');
    }
    if ($m == 'file_gral') {
        include('view/landfast/file_general.php');
    }
    if ($m == 'file_landfast') {
        include('view/landfast/file_landfast.php');
    }
    //Coodinadora----------------------------------------------
    if ($m == 'coordinadora') {
        include('view/coordinadora/view.html');
    }

    //Leer Bultos Varios
    if ($m == 'leer_bulto_varios') {
        include('view/leer_bulto_varios/modal_cargar_bulto_total.html');
        include('view/leer_bulto_varios/modal_cierre_pedido.html');
        include('view/leer_bulto_varios/modal_leer.html');
        include('view/leer_bulto_varios/view.html');
    }

    //Leer Bultos Solo
    if ($m == 'leer_bulto_solo') {
        include('view/leer_bulto_solo/modal_cierre_pedido.html');
        include('view/leer_bulto_solo/modal_caja_fria.html');
        include('view/leer_bulto_solo/modal_leer.html');
        include('view/leer_bulto_solo/view.html');
    }

    //Listar Pedidos
    if ($m == 'listar_pedidos') {
        include('view/listar_pedidos/view.html');
        include('view/listar_pedidos/modal_bultos.html');
    }

    //Verificador
    if ($m == 'verificador') {
        include('view/verificador/modal_tabla.html');
        include('view/verificador/view.html');
    }

    if ($m == 'verificador_r') {
        include('view/verificador/view_r.html');
    }

    //Gestor de ciudades
    if ($m == 'ges_ciu') {
        include('view/ges_ciu/modal_crear_ciudad.html');
        include('view/ges_ciu/view.html');
    }

    //Importes
    if ($m == 'cargue_importe') {
        include('view/verificador/carga_importe.php');
    }

    //Verificar Bulto
    if ($m == 'verficar_bulto') {
        include('view/bulto_verificar/view.html');
    }

    //Menu de cambio de Agencia
    if ($m == 'cambio_agencia') {
        include('view/cambio_agencia/view.html');
    }

    //Menu Integracion
    if ($m == 'integra_cosmetica') {
        include('view/integra_cosmetica/view.html');
    }

    if ($m == 'pedidos_internos') {
        include('view/pedidos_internos/view.html');
    }

    if ($m == 'pedidos_percos') {
        include('view/pedidos_percos/view.html');
    }

    if ($m == 'recep_percos') {
        include('view/recep_percos/view.html');
    }

    if ($m == 'movimi_percos') {
        include('view/movimi_percos/view.html');
    }

    if ($m == 'devolu_percos') {
        include('view/devolu_percos/view.html');
    }

    if ($m == 'stock_percos') {
        include('view/monitores/stock.html');
    }

    if ($m == 'gestor_rutas') {
        include('view/gestor_rutas/view.html');
        include('view/gestor_rutas/modal_crear_ruta.html');
        include('view/gestor_rutas/modal_pedidos_ruta.html');
    }

    if($m == 'detalles_tabla'){
        
        include('view/verificador/detalles_tabla.html');
        include('view/verificador/modal_detalle.html');
        include('view/verificador/modal_confirmar.html');
    }
}
