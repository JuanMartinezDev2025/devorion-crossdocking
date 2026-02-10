<?php


header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
// --- Excepción puntual fuera de la lógica de módulos ---
if (strpos($m, 'info_producto') !== false) {
    include('view/qr_calidad/info_producto.html');
    return;
}
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : '';
$rol = isset($_SESSION['permisos_acceso']) ? $_SESSION['permisos_acceso'] : '';

include_once(__DIR__ . '/../database.php');

unset($_SESSION['modulos_permitidos']);

$modulosPorRol = [
    'Bulto' => [
        
        'verficar_bulto',
        'informe_bulto',
        'reporte_error'
    ],
    'inventario' => [
        'ingresa_toma'
    ],
    'Cliente' => [
      
        'consul_bulto'
    ],
    'integraciones' => [
        'integra_cosmetica',
        'pedidos_internos'
    ],
    'integraciones_comstik' => [
        'pedidos_percos',
        'recep_percos',
        'movimi_percos',
        'devolu_percos',
        'stock_percos',
        'articulos_pedIn',
        'destinatarios_pedIn',
        'maestras_pedIn',
        'pedidos_pedIn',
        'recepciones_pedIn'
    ],
    'Super Admin Transporte' => [
    
        'logitrack',
        'solistica',
        'landfast',
        'coordinadora',
        'listar_pedidos',
        'leer_bulto_varios',
        'leer_bulto_solo',
        'cambio_agencia',
        'unificar_remesa',
        'gestor_rutas',
        'crossdocking_pedidos',
        'crossdocking_print',
        'crossdocking_expedir',
        'crossdocking_report',
        'crossdocking_traslado',
        'crossdocking_recepcion'
    ],
    'Auxiliar Despacho' => [
       
        'leer_bulto_varios',
        'leer_bulto_solo'
    ],
    'Super Admin Operaciones' => [
       
        'verificador',
        'ges_ciu',
        'orden_transporte',
        'verificador_r',
        'inventarios',
        'gestor_novedades_invent',
        'ingresa_toma'
    ],
    'Auxiliar Almacen' => [
       
        'verficar_bulto',
        'informe_bulto',
        'reporte_error',
        'ingresa_toma'
    ],
    'Auxiliar Recepciones' => [
      
        'verificador_r'
    ],
    'Analista Operaciones' => [
       
        'verificador',
        'ges_ciu',
        'orden_transporte',
        'integra_cosmetica',
        'pedidos_internos',
        'pedidos_percos',
        'recep_percos',
        'movimi_percos',
        'devolu_percos',
        'stock_percos',
        'articulos_pedIn',
        'destinatarios_pedIn',
        'maestras_pedIn',
        'pedidos_pedIn',
        'recepciones_pedIn'
    ],
    'Super Admin' => [
       
        'verificador',
        'ges_ciu',
        'orden_transporte',
        'inventarios',
        'gestor_novedades_invent',
        'ingresa_toma',
        'listar_pedidos',
        'leer_bulto_varios',
        'leer_bulto_solo',
        'cambio_agencia',
        'unificar_remesa',
        'gestor_rutas',
        'crossdocking_pedidos',
        'crossdocking_print',
        'crossdocking_expedir',
        'crossdocking_report',
        'crossdocking_traslado',
        'crossdocking_recepcion',
        'file_gral',
        'file_landfast',
        'coordinadora',
        'integra_cosmetica',
        'pedidos_internos',
        'pedidos_percos',
        'recep_percos',
        'movimi_percos',
        'devolu_percos',
        'stock_percos',
        'articulos_pedIn',
        'destinatarios_pedIn',
        'maestras_pedIn',
        'pedidos_pedIn',
        'recepciones_pedIn',
        'detalles_tabla',
        'gestor_usuarios',
        'monitor3d_alsacia',
        'monitor3d_celta',
        'monitor3d_intexzona',
        'estados_calidad',
        'tipos_productos'
    ],
    'Super Admin TI' => [
        
        'unificar_remesa',
        'inventarios',
        'ingresa_toma',
        'logitrack',
        'solistica',
        'landfast',
        'file_gral',
        'file_landfast',
        'coordinadora',
        'leer_bulto_varios',
        'leer_bulto_solo',
        'listar_pedidos',
        'verificador',
        'verificador_r',
        'ges_ciu',
        'cargue_importe',
        'verficar_bulto',
        'cambio_agencia',
        'integra_cosmetica',
        'pedidos_internos',
        'pedidos_percos',
        'recep_percos',
        'movimi_percos',
        'devolu_percos',
        'stock_percos',
        'articulos_pedIn',
        'destinatarios_pedIn',
        'maestras_pedIn',
        'pedidos_pedIn',
        'recepciones_pedIn',
        'gestor_rutas',
        'detalles_tabla',
        'gestor_usuarios',
        'gestor_novedades_invent',
        'orden_transporte',
        'estados_calidad',
        'tipos_productos',
        'crossdocking_pedidos',
        'crossdocking_print',
        'crossdocking_expedir',
        'crossdocking_report',
        'crossdocking_traslado',
        'crossdocking_recepcion',
        'monitor3d_alsacia',
        'monitor3d_celta',
        'monitor3d_intexzona',
        'monitor3d_cartagena'
    ]
];
// --- Lógica de permisos dinámicos ---
$modulos_por_defecto = $modulosPorRol[$rol] ?? [];

// Consulta excepciones (ocultar)
$modulos_ocultos = [];
$sql = "SELECT modulo FROM modulos_excepciones WHERE id_user = '$id_user'";
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $modulos_ocultos[] = $row['modulo'];
}

// Consulta módulos adicionales (agregar)
$modulos_adicionales = [];
$sql = "SELECT modulo FROM modulos_permitidos WHERE id_user = '$id_user'";
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $modulos_adicionales[] = $row['modulo'];
}

// Aplica lógica: módulos por defecto menos los ocultos, más los adicionales
$modulos_finales = array_diff($modulos_por_defecto, $modulos_ocultos);
$modulos_finales = array_merge($modulos_finales, $modulos_adicionales);
$modulos_finales = array_unique($modulos_finales);
$_SESSION['modulos_permitidos'] = $modulos_finales;

// --- Definición de vistas por módulo ---
$modulos_vistas = [
    'verificador' => [
        'view/verificador/modal_tabla.html',
        'view/verificador/view.html'
    ],
    'verificador_r' => [
        'view/verificador/view_r.html'
    ],
    'ges_ciu' => [
        'view/ges_ciu/modal_crear_ciudad.html',
        'view/ges_ciu/view.html'
    ],
    'orden_transporte' => [
        'view/orden_transporte/view.html',
        'view/orden_transporte/modal_prueba.html',
        'view/orden_transporte/modal_agregar.html',
        'view/orden_transporte/modal_editar.html',
        'view/orden_transporte/modal_consultar.html',
        'view/orden_transporte/modal_eliminar.html'
    ],
    'gestor_usuarios' => [
        'view/gestor_usuarios/view.html',
        'view/gestor_usuarios/modal_crear_usuario.html',
        'view/gestor_usuarios/modal_editar_usuario.html',
        'view/gestor_usuarios/modal_clave_usuario.html'
    ],
    'gestor_rutas' => [
        'view/gestor_rutas/view.html',
        'view/gestor_rutas/modal_crear_ruta.html',
        'view/gestor_rutas/modal_pedidos_ruta.html'
    ],
    'gestor_novedades_invent' => [
        'view/gestor_novedades_invent/view.html'
    ],
    'detalles_tabla' => [
        'view/verificador/detalles_tabla.html',
        'view/verificador/modal_detalle.html',
        'view/verificador/modal_confirmar.html'
    ],
    'cargue_importe' => [
        'view/verificador/carga_importe.php'
    ],
    'verficar_bulto' => [
        'view/bulto_verificar/view.html',
        'view/bulto_verificar/confirma_lote.html',
        'view/bulto_verificar/modal_alerta.html'
    ],
    'informe_bulto' => [
        'view/informe_bulto/view.html',
        'view/informe_bulto/modal_articulo.html'
    ],
    'reporte_error' => [
        'view/reporte_error/view.html'
    ],
    'inventarios' => [
        'view/inventarios/view.html',
        'view/inventarios/modal_asignar_operario.html',
       
    ],
    'ingresa_toma' => [
        'view/inventarios/ingresa_toma.html'
    ],
    'listar_pedidos' => [
        'view/listar_pedidos/view.html',
        'view/listar_pedidos/modal_bultos.html'
    ],
    'leer_bulto_varios' => [
        'view/leer_bulto_varios/modal_cargar_bulto_total.html',
        'view/leer_bulto_varios/modal_cierre_pedido.html',
        'view/leer_bulto_varios/modal_leer.html',
        'view/leer_bulto_varios/view.html'
    ],
    'leer_bulto_solo' => [
        'view/leer_bulto_solo/modal_cierre_pedido.html',
        'view/leer_bulto_solo/modal_caja_fria.html',
        'view/leer_bulto_solo/modal_leer.html',
        'view/leer_bulto_solo/view.html'
    ],
    'coordinadora' => [
        'view/coordinadora/view.html'
    ],
    'logitrack' => [
        'view/logitrack/view.html',
        'view/logitrack/detalle_pedido.html'
    ],
    'solistica' => [
        'view/solistica/detalle_pedido.html',
        'view/solistica/modal_conf_guia.html',
        'view/solistica/view.html'
    ],
    'landfast' => [
        'view/landfast/view.html'
    ],
    'file_gral' => [
        'view/landfast/file_general.php'
    ],
    'file_landfast' => [
        'view/landfast/file_landfast.php'
    ],
    'cambio_agencia' => [
        'view/cambio_agencia/view.html'
    ],
    'integra_cosmetica' => [
        'view/integra_cosmetica/view.html'
    ],
    'pedidos_internos' => [
        'view/pedidos_internos/view.html'
    ],
    'pedidos_percos' => [
        'view/pedidos_percos/view.html'
    ],
    'recep_percos' => [
        'view/recep_percos/view.html'
    ],
    'movimi_percos' => [
        'view/movimi_percos/view.html'
    ],
    'devolu_percos' => [
        'view/devolu_percos/view.html'
    ],
    'stock_percos' => [
        'view/monitores/stock.html'
    ],
    'articulos_pedIn' => [
        'view/percos/pedidos_in/articulos/view.html'
    ],
    'destinatarios_pedIn' => [
        'view/percos/pedidos_in/destinatarios/view.html'
    ],
    'maestras_pedIn' => [
        'view/percos/pedidos_in/maestras/view.html'
    ],
    'pedidos_pedIn' => [
        'view/percos/pedidos_in/pedidos/view.html'
    ],
    'recepciones_pedIn' => [
        'view/percos/pedidos_in/recepciones/view.html'
    ],
    'crossdocking_pedidos' => [
        'view/crossdocking/view.html',
        'view/crossdocking/modal_prueba.html',
        'view/crossdocking/modal_agregar.html',
        'view/crossdocking/modal_etiquetas.html',
        'view/crossdocking/modal_editar.html',
        'view/crossdocking/modal_consultar.html',
        'view/crossdocking/modal_eliminar.html'
    ],
    'crossdocking_print' => [
        'view/crossdocking/view_print.html'
    ],
    'crossdocking_expedir' => [
        'view/crossdocking/view_expedir.html',
        'view/crossdocking/modal_bultos.html',
        'view/crossdocking/modal_tipo_servicio.html'
    ],
    'crossdocking_report' => [
        'view/crossdocking/view_general.html'
    ],
    'crossdocking_traslado' => [
        'view/crossdocking/view_traslado.html',
        'view/crossdocking/modal_traslado.html'
    ],
    'crossdocking_recepcion' => [
        'view/crossdocking/view_recepcion.html',
        'view/crossdocking/modal_recepcion.html'
    ],
    'monitor3d_alsacia' => [
        'view/monitor3d/alsacia.html'
    ],
    'monitor3d_celta' => [
        'view/monitor3d/celta.html'
    ],
    'monitor3d_intexzona' => [
        'view/monitor3d/intexzona.html'
    ],
    'monitor3d_cartagena' => [
    'view/monitor3d/cartagena.html'
    ],
    'estados_calidad' => [
        'view/qr_calidad/estados_calidad.html'
    ],
    'tipos_productos' => [
        'view/qr_calidad/tipos_productos.html'
    ]
    // Agrega aquí cualquier otro módulo que tengas en el menú o controlador
];


if ($m == 'inicio') {
    include('view/inicio/view.html');
    return;
}

// --- BLOQUE ÚNICO DE INCLUSIÓN DE VISTAS ---
if (
    isset($_SESSION['modulos_permitidos']) &&
    in_array($m, $_SESSION['modulos_permitidos']) &&
    isset($modulos_vistas[$m])
) {
    foreach ($modulos_vistas[$m] as $vista) {
        include($vista);
    }
    return;
}



?>
