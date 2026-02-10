<?php
error_reporting(0);
$dato = $_GET['user'];
//echo $dato;
?>


<!doctype html>
<html lang="en" dir="">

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

    <link rel='stylesheet' href='assets/vendor/fullcalendar/core/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/daygrid/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/timegrid/main.css' />
    <link rel='stylesheet' href='assets/vendor/fullcalendar/list/main.css' />
    <link rel="stylesheet" href="assets/vendor/mapbox/mapbox-gl.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

</head>

<style>
    .frame{
        width: 100%;
        height: 97.8svb;
        overflow: hidden;
    }
</style>
<body class=" ">

    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">
        <div class="">
            <div class="container-fluid py-4">
               
                <!-- <iframe class="frame" src="http://localhost/orion/main.php?verificador" frameborder="0"></iframe> -->
                <?php 
                    include('view/verificador/detalles_tabla.html');
                    include('view/verificador/modal_detalle.html');
                    include('view/verificador/modal_confirmar.html');
                    include('view/verificador/modal_confirmar_todos.html');
                ?>
            </div>
        </div>
    </div>
    <!-- Wrapper End-->

    <!-- Backend Bundle JavaScript -->
    <script src="assets/js/backend-bundle.min.js"></script>

    <script src="../devorion/js/verificador/view.js"></script>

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