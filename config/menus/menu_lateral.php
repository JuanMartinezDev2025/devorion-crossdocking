
<?php

$ruta = explode("?", $_SERVER['REQUEST_URI']);
$m = isset($ruta[1]) ? $ruta[1] : '';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : '';
$bodega = isset($_SESSION['bodega']) ? $_SESSION['bodega'] : '';

// --- Consulta módulos permitidos para el usuario ---
include_once(__DIR__ . '/../database.php');
$modulos_permitidos = [];
if (isset($_SESSION['modulos_permitidos']) && is_array($_SESSION['modulos_permitidos'])) {
    $modulos_permitidos = $_SESSION['modulos_permitidos'];
} else if ($id_user) {
    $sql = "SELECT modulo FROM modulos_permitidos WHERE id_user = '$id_user'";
    $result = $mysqli->query($sql);
    while ($row = $result->fetch_assoc()) {
        $modulos_permitidos[] = $row['modulo'];
    }
}

$meta_modulos = [
     'verficar_bulto' => [
        'nombre' => 'Verificar Bulto',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Mesa Packing'
    ],
    'informe_bulto' => [
        'nombre' => 'Informe Bulto',
        'icono' => '<i class="las la-file-alt"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Mesa Packing'
    ],
    'reporte_error' => [
        'nombre' => 'Reporte Error',
        'icono' => '<i class="las la-exclamation-triangle"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Mesa Packing'
    ],
    'ingresa_toma' => [
    'nombre' => 'Ingresa Toma',
    'icono' => '<i class="las la-clipboard-list"></i>',
    'grupo' => 'operaciones',
    'submenu' => 'Inventarios'
],
    // OPERACIONES
    'verificador' => [
        'nombre' => 'Verificador de Pedidos',
        'icono' => '<i class="ri-file-excel-2-line"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Pedidos y Solicitudes'
    ],
    'ges_ciu' => [
        'nombre' => 'Gestor de Codigos Dane',
        'icono' => '<i class="ri-building-2-fill"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Pedidos y Solicitudes'
    ],
    'orden_transporte' => [
        'nombre' => 'Ordenes de Transporte',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Pedidos y Solicitudes'
    ],
    'verificador_r' => [
        'nombre' => 'Verificador de Recepciones',
        'icono' => '<i class="ri-file-excel-2-line"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Recepción'
    ],
    'inventarios' => [
        'nombre' => 'Asignacion de Toma',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Inventarios'
    ],
    'gestor_novedades_invent' => [
        'nombre' => 'Gestor de Novedades',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'operaciones',
        'submenu' => 'Inventarios'
    ],

    // INTEGRACIONES
    'integra_cosmetica' => [
        'nombre' => 'Recepciones',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Cosmetika'
    ],
    'pedidos_internos' => [
        'nombre' => 'Pedidos Internos',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Cosmetika'
    ],
    'pedidos_percos' => [
        'nombre' => 'Pedidos',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Percos'
    ],
    'recep_percos' => [
        'nombre' => 'Recepciones',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Percos'
    ],
    'movimi_percos' => [
        'nombre' => 'Movimientos',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Percos'
    ],
    'devolu_percos' => [
        'nombre' => 'Devoluciones',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Percos'
    ],
    'stock_percos' => [
        'nombre' => 'Stock',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'integraciones',
        'submenu' => 'Percos'
    ],

    // TRANSPORTE
    'logitrack' => [
        'nombre' => 'LogiTrack',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Integraciones'
    ],
    'solistica' => [
        'nombre' => 'Solistica',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Integraciones'
    ],
    'landfast' => [
        'nombre' => 'LandFast',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Integraciones'
    ],
    'listar_pedidos' => [
        'nombre' => 'Pedidos Leidos',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pedidos'
    ],
    'leer_bulto_varios' => [
        'nombre' => 'Lectura Masiva',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pedidos'
    ],
    'leer_bulto_solo' => [
        'nombre' => 'Lectura Individual',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pedidos'
    ],
    'crossdocking_pedidos' => [
        'nombre' => 'Cargue de pedidos',
        'icono' => '<i class="ri-file-excel-2-line"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Crossdocking'
    ],
    'crossdocking_traslado' => [
        'nombre' => 'Traslado a CEDI',
        'icono' => '<i class="ri-building-2-fill"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Crossdocking'
    ],
    'crossdocking_recepcion' => [
        'nombre' => 'Recepción',
        'icono' => '<i class="ri-building-2-fill"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Crossdocking'
    ],
    'crossdocking_expedir' => [
        'nombre' => 'Expedición de pedidos',
        'icono' => '<i class="ri-building-2-fill"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Crossdocking'
    ],
    'crossdocking_report' => [
        'nombre' => 'Informe de seguimiento',
        'icono' => '<i class="ri-file-excel-2-line"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Crossdocking'
    ],
    'cambio_agencia' => [
        'nombre' => 'Cambio de Agencia',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pendiente'
    ],
    'unificar_remesa' => [
        'nombre' => 'Unificar Remesa',
        'icono' => '<i class="las la-box"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pendiente'
    ],
    'gestor_rutas' => [
        'nombre' => 'Rutas',
        'icono' => '<i class="las la-shipping-fast"></i>',
        'grupo' => 'transporte',
        'submenu' => 'Pendiente'
    ],

    // ADMINISTRACION TI
    'gestor_usuarios' => [
        'nombre' => 'Gestor Usuarios',
        'icono' => '<i class="fas fa-users-cog"></i>',
        'grupo' => 'administracion_ti',
        'submenu' => null
    ],

    // CODIGO QR
    'estados_calidad' => [
        'nombre' => 'Estados de Calidad',
        'icono' => '<i class="fas fa-check-circle"></i>',
        'grupo' => 'codigo_qr',
        'submenu' => null
    ],
    'tipos_productos' => [
        'nombre' => 'Calificación de Productos',
        'icono' => '<i class="fas fa-boxes"></i>',
        'grupo' => 'codigo_qr',
        'submenu' => null
    ],

    // MONITORES
    'monitor3d_alsacia' => [
        'nombre' => 'Monitor Alsacia',
        'icono' => '<i class="las la-tv"></i>',
        'grupo' => 'monitores',
        'submenu' => null
    ],
    'monitor3d_celta' => [
        'nombre' => 'Monitor Celta',
        'icono' => '<i class="las la-tv"></i>',
        'grupo' => 'monitores',
        'submenu' => null
    ],
    'monitor3d_intexzona' => [
        'nombre' => 'Monitor Intexzona',
        'icono' => '<i class="las la-tv"></i>',
        'grupo' => 'monitores',
        'submenu' => null
    ],
    'monitor3d_cartagena' => [
    'nombre' => 'Monitor Cartagena',
    'icono' => '<i class="las la-tv"></i>',
    'grupo' => 'monitores',
    'submenu' => null
    ]
];



// --- Agrupa los módulos permitidos ---
$modulos_agrupados = [];
foreach ($modulos_permitidos as $modulo) {
    if (isset($meta_modulos[$modulo])) {
        $grupo = $meta_modulos[$modulo]['grupo'] ?? 'otros';
        $submenu = $meta_modulos[$modulo]['submenu'] ?? null;
        if ($submenu) {
            $modulos_agrupados[$grupo]['submenus'][$submenu][] = $modulo;
        } else {
            $modulos_agrupados[$grupo]['items'][] = $modulo;
        }
    } else {
        $modulos_agrupados['otros']['items'][] = $modulo;
    }
}

// --- Menú lateral dinámico ---
?>

<!-- Menú Inicio visible para todos -->
<li class="<?php echo ($m == 'inicio') ? 'active' : ''; ?>">
    <a href="?inicio">
        <i class="las la-home"></i>
        <span>Inicio</span>
    </a>
</li>
<?php if (!empty($modulos_permitidos)) { ?>
    <li class="menu-title"></li>
    <?php
    // OPERACIONES
    if (isset($modulos_agrupados['operaciones'])) {
        ?>
        <li>
            <a href="#OperacionesPermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-cogs"></i><span>Operaciones</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="OperacionesPermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['operaciones']['submenus'] ?? [] as $submenu => $modulos) {
                    echo '<li>
                        <a href="#' . preg_replace('/\s+/', '', $submenu) . 'Operaciones" class="collapsed" data-toggle="collapse" aria-expanded="false">
                            <i class="las la-shipping-fast"></i><span>' . $submenu . '</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="' . preg_replace('/\s+/', '', $submenu) . 'Operaciones" class="iq-submenu collapse" data-parent="#OperacionesPermitidos">';
                    foreach ($modulos as $modulo) {
                        $meta = $meta_modulos[$modulo];
                        echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                    }
                    echo '</ul></li>';
                }
                foreach ($modulos_agrupados['operaciones']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    // INTEGRACIONES
    if (isset($modulos_agrupados['integraciones'])) {
        ?>
        <li>
            <a href="#IntegracionesPermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-box"></i><span>Integraciones</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="IntegracionesPermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['integraciones']['submenus'] ?? [] as $submenu => $modulos) {
                    echo '<li>
                        <a href="#' . preg_replace('/\s+/', '', $submenu) . 'Integraciones" class="collapsed" data-toggle="collapse" aria-expanded="false">
                            <i class="las la-box"></i><span>' . $submenu . '</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="' . preg_replace('/\s+/', '', $submenu) . 'Integraciones" class="iq-submenu collapse" data-parent="#IntegracionesPermitidos">';
                    foreach ($modulos as $modulo) {
                        $meta = $meta_modulos[$modulo];
                        echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                    }
                    echo '</ul></li>';
                }
                foreach ($modulos_agrupados['integraciones']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    // TRANSPORTE
    if (isset($modulos_agrupados['transporte'])) {
        ?>
        <li>
            <a href="#TransportePermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-truck"></i><span>Transporte</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="TransportePermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['transporte']['submenus'] ?? [] as $submenu => $modulos) {
                    $icono = '<i class="las la-box"></i>';
                    if ($submenu == 'Integraciones') $icono = '<i class="las la-plug"></i>';
                    if ($submenu == 'Pedidos') $icono = '<i class="las la-box"></i>';
                    if ($submenu == 'Crossdocking') $icono = '<i class="las la-warehouse"></i>';
                    if ($submenu == 'Pendiente') $icono = '<i class="las la-clock"></i>';
                    echo '<li>
                        <a href="#' . preg_replace('/\s+/', '', $submenu) . 'Transporte" class="collapsed" data-toggle="collapse" aria-expanded="false">'
                        . $icono . '<span>' . $submenu . '</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="' . preg_replace('/\s+/', '', $submenu) . 'Transporte" class="iq-submenu collapse" data-parent="#TransportePermitidos">';
                    foreach ($modulos as $modulo) {
                        $meta = $meta_modulos[$modulo];
                        echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                    }
                    echo '</ul></li>';
                }
                foreach ($modulos_agrupados['transporte']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    // ADMINISTRACION TI
    if (isset($modulos_agrupados['administracion_ti'])) {
        ?>
        <li>
            <a href="#AdministracionTIPermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fas fa-cogs"></i><span>Administracion TI</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="AdministracionTIPermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['administracion_ti']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    // CODIGO QR
    if (isset($modulos_agrupados['codigo_qr'])) {
        ?>
        <li>
            <a href="#CodigoQRPermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fas fa-qrcode"></i><span>QR Calidad</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="CodigoQRPermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['codigo_qr']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    // MONITORES
    if (isset($modulos_agrupados['monitores'])) {
        ?>
        <li>
            <a href="#MonitoresPermitidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-desktop"></i><span>Monitores</span>
                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
            </a>
            <ul id="MonitoresPermitidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <?php
                foreach ($modulos_agrupados['monitores']['items'] ?? [] as $modulo) {
                    $meta = $meta_modulos[$modulo];
                    echo '<li><a href="?' . $modulo . '">' . $meta['icono'] . '<span>' . $meta['nombre'] . '</span></a></li>';
                }
                ?>
            </ul>
        </li>
        <?php
    }
    /* Otros módulos no agrupados
    if (isset($modulos_agrupados['otros'])) {
        foreach ($modulos_agrupados['otros']['items'] as $modulo) {
            
            echo '<li><a href="?' . $modulo . '"><span>' . $modulo . '</span></a></li>';
        }
    }*/
    ?>
<?php } ?>