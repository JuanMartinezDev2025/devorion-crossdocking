<?php
$ruta = explode("?", $_SERVER['REQUEST_URI']);
$m = $ruta[1];

session_start();
$permiso_usuario = $_SESSION['permisos_acceso'];
$bodega = $_SESSION['bodega'];

//Inicio
$i = '';
$lg = '';
$sl = '';
$ld = '';
$co = '';
$ver = '';
$verr = '';
$lbv = '';
$lbs = '';
$gc = '';
$vimp = '';
$vb = '';
$lp = '';
$ib = '';
$ca = '';
$ic = '';
$pi = '';
$cb = '';
$pp = '';
$rp = '';
$mp = '';
$dp = '';
$re = '';
$gr = '';

if ($m == 'inicio') {
    $i = 'active';
}
if ($m == 'logitrack') {
    $lg = 'active';
}
if ($m == 'solistica') {
    $sl = 'active';
}
if ($m == 'landfast') {
    $ld = 'active';
}
if ($m == 'coordinadora') {
    $co = 'active';
}
if ($m == 'verificador') {
    $ver = 'active';
}
if ($m == 'verificador_r') {
    $verr = 'active';
}

if ($m == 'leer_bulto_varios') {
    $lbv = 'active';
}

if ($m == 'leer_bulto_solo') {
    $lbs = 'active';
}

if ($m == 'ges_ciu') {
    $gc = 'active';
}

if ($m == 'cargue_importe') {
    $vimp = 'active';
}

if ($m == 'verficar_bulto') {
    $vb = 'active';
}

if ($m == 'listar_pedidos') {
    $lp = 'active';
}

if ($m == 'informe_bulto') {
    $ib = 'active';
}

if ($m == 'cambio_agencia') {
    $ca = 'active';
}

if ($m == 'integra_cosmetica') {
    $ic = 'active';
}

if ($m == 'pedidos_internos') {
    $pi = 'active';
}

if ($m == 'consul_bulto') {
    $cb = 'active';
}

if ($m == 'pedidos_percos') {
    $pp = 'active';
}

if ($m == 'recep_percos') {
    $rp = 'active';
}

if ($m == 'movimi_percos') {
    $mp = 'active';
}

if ($m == 'devolu_percos') {
    $dp = 'active';
}

if ($m == 'reporte_error') {
    $re = 'active';
}

if ($m = 'gestor_rutas') {
    $gr = 'active';
}

if ($permiso_usuario == 'Bulto') { ?>
    <li class="<?php echo $vb; ?>"><a href="?verficar_bulto"><i class="ri-pencil-ruler-fill"></i><span>Verificar
                Bulto</span></a></li>
    <li class="<?php echo $ib; ?>"><a href="?informe_bulto"><i class="ri-bar-chart-box-fill"></i><span>Informes
                Bulto</span></a></li>
    <li class="<?php echo $re; ?>"><a href="?reporte_error"><i class="ri-bar-chart-box-fill"></i><span>Reporte errores</span></a></li>

<?php }
if ($permiso_usuario == 'Cliente') { ?>

    <li class="<?php echo $cb; ?>">
        <a href="?consul_bulto">
            <i class="ri-pencil-ruler-fill"></i>
            <span>Consultar Bulto</span>
        </a>
    </li>
<?php } if ($permiso_usuario == 'inventarios') { ?>
    
<?php } if ($permiso_usuario == 'integraciones') { ?>
    <li>
        <a href="#integraciones" class="collapsed" data-toggle="collapse" aria-expanded="false">
            <i class="las la-box"></i><span>Integraciones</span>
            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
        </a>
        <ul id="integraciones" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            <?php if ($_SESSION['username'] == 'cosmetika') { ?>
                <li>
                    <a href="#cosmetika" class="collapsed" data-toggle="collapse" aria-expanded="false">
                        <i class="las la-box"></i><span>Cosmetika</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                    </a>
                    <ul id="cosmetika" class="iq-submenu collapse" data-parent="#integraciones">
                        <li class="<?php echo $ic; ?>">
                            <a href="?integra_cosmetica">
                                <i class="las la-box"></i>
                                <span>Recepciones</span>
                            </a>
                        </li>
                        <li class="<?php echo $pi; ?>">
                            <a href="?pedidos_internos">
                                <i class="las la-box"></i>
                                <span>Pedidos</span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } else { ?>
                <li>
                    <a href="#percos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                        <i class="las la-box"></i><span>Percos</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                    </a>
                    <ul id="percos" class="iq-submenu collapse" data-parent="#integraciones">
                        <li class="<?php echo $pp; ?>">
                            <a href="?pedidos_percos">
                                <i class="las la-box"></i>
                                <span>Pedidos</span>
                            </a>
                        </li>
                        <li class="<?php echo $rp; ?>">
                            <a href="?recep_percos">
                                <i class="las la-box"></i>
                                <span>Recepciones</span>
                            </a>
                        </li>
                        <li class="<?php echo $mp; ?>">
                            <a href="?movimi_percos">
                                <i class="las la-box"></i>
                                <span>Movimientos</span>
                            </a>
                        </li>
                        <li class="<?php echo $dp; ?>">
                            <a href="?devolu_percos">
                                <i class="las la-box"></i>
                                <span>Devoluciones</span>
                            </a>
                        </li>
                        <li class="<?php echo $stkp; ?>">
                            <a href="?stock_percos">
                                <i class="las la-box"></i>
                                <span>Stock</span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
        </ul>
<?php } else if ($permiso_usuario == 'Super Admin') { ?>
    <li>
        <a href="#Pedidos" class="collapsed" data-toggle="collapse" aria-expanded="false">
            <i class="las la-shipping-fast"></i><span>Pedidos</span>
            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
        </a>
        <ul id="Pedidos" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            <li class="<?php echo $ca; ?>"><a href="?cambio_agencia"><i class="las la-box"></i><span>Cambio de
                        Agencia</span></a></li>
            <li class="<?php echo $lg; ?>"><a href="?logitrack"><i class="las la-shipping-fast"></i><span>LogiTrack</span></a></li>
            <li class="<?php echo $sl; ?>"><a href="?solistica"><i class="las la-shipping-fast"></i><span>Solistica</span></a></li>
            <li class="<?php echo $ld; ?>"><a href="?landfast"><i class="las la-shipping-fast"></i><span>LandFast</span></a>
            </li>
            <li class="<?php echo $co; ?>"><a href="?coordinadora"><i class="las la-shipping-fast"></i><span>Coordinadora</span></a></li>
        </ul>
    </li>

    <li>
        <a href="#Verificador" class="collapsed" data-toggle="collapse" aria-expanded="false">
            <i class="las la-home"></i><span>Verificador</span>
            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
        </a>
        <ul id="Verificador" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            <li class="<?php echo $ver; ?>"><a href="?verificador"><i class="ri-file-excel-2-line"></i><span>Verificador Pedidos</span></a></li>
            <li class="<?php echo $verr; ?>"><a href="?verificador_r"><i class="ri-file-excel-2-line"></i><span>Verificador Recepcion</span></a></li>
            <li class="<?php echo $gc; ?>"><a href="?ges_ciu"><i class="ri-building-2-fill"></i><span>Gestor Ciudades</span></a></li>
            <li class="<?php echo $vimp; ?>"><a href="?cargue_importe"><i class="ri-file-excel-2-line"></i><span>Cargue de Importe</span></a></li>
        </ul>
    </li>

    <li>
        <a href="#leer_bulto" class="collapsed" data-toggle="collapse" aria-expanded="false">
            <i class="las la-box"></i><span>Leer Bulto</span>
            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
        </a>
        <ul id="leer_bulto" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            <li class="<?php echo $lp; ?>"><a href="?listar_pedidos"><i class="las la-box"></i><span>Listar Pedidos</span></a></li>
            <li class="<?php echo $lbs; ?>"><a href="?gestor_rutas"><i class="las la-box"></i><span>Rutas</span></a></li>
            <li class="<?php echo $lbv; ?>"><a href="?leer_bulto_varios"><i class="las la-box"></i><span>Lectura Masiva</span></a></li>
            <li class="<?php echo $lbs; ?>"><a href="?leer_bulto_solo"><i class="las la-box"></i><span>Lectura Individual</span></a></li>
        </ul>
    </li>

    <li>
        <a href="#integraciones" class="collapsed" data-toggle="collapse" aria-expanded="false">
            <i class="las la-box"></i><span>Integraciones</span>
            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
        </a>
        <ul id="integraciones" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            <li>
                <a href="#cosmetika" class="collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-box"></i><span>Cosmetika</span>
                    <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                    <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                </a>
                <ul id="cosmetika" class="iq-submenu collapse" data-parent="#integraciones">
                    <li class="<?php echo $ic; ?>">
                        <a href="?integra_cosmetica">
                            <i class="las la-box"></i>
                            <span>Recepciones</span>
                        </a>
                    </li>
                    <li class="<?php echo $pi; ?>">
                        <a href="?pedidos_internos">
                            <i class="las la-box"></i>
                            <span>Pedidos Internos</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#percos" class="collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-box"></i><span>Percos</span>
                    <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                    <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                </a>
                <ul id="percos" class="iq-submenu collapse" data-parent="#integraciones">
                    <li class="<?php echo $pp; ?>">
                        <a href="?pedidos_percos">
                            <i class="las la-box"></i>
                            <span>Pedidos</span>
                        </a>
                    </li>
                    <li class="<?php echo $rp; ?>">
                        <a href="?recep_percos">
                            <i class="las la-box"></i>
                            <span>Recepciones</span>
                        </a>
                    </li>
                    <li class="<?php echo $mp; ?>">
                        <a href="?movimi_percos">
                            <i class="las la-box"></i>
                            <span>Movimientos</span>
                        </a>
                    </li>
                    <li class="<?php echo $dp; ?>">
                        <a href="?devolu_percos">
                            <i class="las la-box"></i>
                            <span>Devoluciones</span>
                        </a>
                    </li>
                    <li class="<?php echo $stkp; ?>">
                        <a href="?stock_percos">
                            <i class="las la-box"></i>
                            <span>Stock</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </li>
<?php } ?>