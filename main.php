
<?php
error_reporting(0);
session_start();

// Headers anti-cache mejorados
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0, no-transform");
header("Pragma: no-cache");
header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
// Permitir acceso libre a info_producto
if ($_SESSION['id_user'] == '' && !isset($_GET['info_producto'])) {
    header('Location: index.php');
    exit;
}



// Detectar si es página info_producto
$es_info_producto = isset($_GET['info_producto']);
?>

<!doctype html>
<html lang="es" dir="">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Orion | Sistema de Integracion</title>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.png" />
    <link rel="stylesheet" href="assets/css/backend.css?v=2.0.0">
    <link rel="stylesheet" href="assets/vendor/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
    <link rel="stylesheet" href="assets/vendor/remixicon/fonts/remixicon.css">
    <link rel="stylesheet" href="assets/vendor/@icon/dripicons/dripicons.css">
    <link rel="stylesheet" href="config/menus/menu_lateral.css">

    <link rel='stylesheet' href='assets/vendor/fullcalendar/core/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/daygrid/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/timegrid/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/list/main.css' />
    <link rel="stylesheet" href="assets/vendor/mapbox/mapbox-gl.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <?php if ($es_info_producto): ?>
    <style>
        /* Ocultar menús para info_producto */
        .iq-sidebar,
        .iq-top-navbar,
        .iq-footer {
            display: none !important;
        }
        
        /* Ajustar el contenido para ocupar toda la pantalla */
        .wrapper {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .content-page {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 0 !important;
        }
        
        body {
            background: #f8f9fa !important;
        }
        
        .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    <?php endif; ?>

</head>

<body class="<?php echo $es_info_producto ? 'info-producto-page' : ''; ?>">

    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">

        <div class="iq-sidebar  rtl-iq-sidebar sidebar-default ">
            <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
                <a href="?inicio" class="header-logo">
                    <img src="assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                    <img src="assets/images/logo-white.png" class="img-fluid rounded-normal darkmode-logo" alt="logo">
                </a>
                <div class="iq-menu-bt-sidebar">
                    <i class="las la-bars wrapper-menu"></i>
                </div>
            </div>
            <div class="data-scrollbar" data-scroll="1">
                <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">
                        <?php include('config/menus/menu_lateral.php'); ?>
                    </ul>
                </nav>
                <div class="p-3"></div>
            </div>
        </div>

        <?php include('config/menus/menu_superior.php'); ?>

        <div class="content-page rtl-page">
            <div class="container-fluid">
                <?php include('config/controlador.php'); ?>
            </div>
        </div>
    </div>
    <!-- Wrapper End-->

    <footer class="iq-footer rtl-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 ">
                    <ul class="list-inline mb-0  rtl-pr-0 rtl-right">
                        <li class="list-inline-item "><a href="">Privacy Policy</a></li>
                        <li class="list-inline-item"><a href="">Terms of Use</a></li>
                    </ul>
                </div>
                <div class="col-lg-6 text-right ">
                    Copyright 2020 <a href="#">Insta Dash</a> All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- Backend Bundle JavaScript -->
    <script src="assets/js/backend-bundle.min.js"></script>

    <script src="config/menus/menu_lateral.js"></script>

    <!-- Flextree Javascript-->
    <script src="assets/js/flex-tree.min.js"></script>
    <script src="assets/js/tree.js"></script>

    <!-- Table Treeview JavaScript -->
    <script src="assets/js/table-treeview.js"></script>

    <!-- Masonary Gallery Javascript -->
    <script src="assets/js/masonry.pkgd.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>

    <!-- Mapbox Javascript -->
    <script src="assets/js/mapbox-gl.js"></script>
    <script src="assets/js/mapbox.js"></script>

    <!-- Fullcalender Javascript -->
    <script src='assets/vendor/fullcalendar/core/main.js'></script>
    <script src='assets/vendor/fullcalendar/daygrid/main.js'></script>
    <script src='assets/vendor/fullcalendar/timegrid/main.js'></script>
    <script src='assets/vendor/fullcalendar/list/main.js'></script>

    <!-- Vectoe Map JavaScript -->
    <script src="assets/js/vector-map-custom.js"></script>

    <!-- Chart Custom JavaScript -->
    <script src="assets/js/chart-custom.js"></script>

    <!-- slider JavaScript -->
    <script src="assets/js/slider.js"></script>

    <!-- app JavaScript -->
    <script src="assets/js/app.js"></script>

    <script src="js/rutasArchivos.js"></script>
    <script src="js/login.js"></script>

    <!-- Persistencia de datos Logitrack -->
    <!-- <script src="js/interval_data.js"></script> -->

    <script lang="javascript" src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

</body>

</html>