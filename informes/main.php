<!doctype html>
<html lang="es" dir="">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Orion | Sistema de Integracion</title>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.png" />
    <link rel="stylesheet" href="../assets/css/backend.css?v=2.0.0">
    <link rel="stylesheet" href="../assets/vendor/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/remixicon/fonts/remixicon.css">
    <link rel="stylesheet" href="../assets/vendor/@icon/dripicons/dripicons.css">

    <link rel="stylesheet" href="../assets/vendor/fullcalendar/core/main.css" />
    <link rel="stylesheet" href="../assets/vendor/fullcalendar/daygrid/main.css" />
    <link rel="stylesheet" href="../assets/vendor/fullcalendar/timegrid/main.css" />
    <link rel="stylesheet" href="../assets/vendor/fullcalendar/list/main.css" />
    <link rel="stylesheet" href="../assets/vendor/mapbox/mapbox-gl.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

</head>

<body class="">

    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->

    <!-- Wrapper Start -->
    <div class="">

        <div class="iq-top-navbar rtl-iq-top-navbar" style="width: 100%; height: 10%;">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-light p-0">
                    <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
                        <a href="#">
                            <img src="../assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                        </a>
                        <a href="#">
                            <img src="logo.png" class="img-fluid rounded-normal light-logo" style="height: 80px;" alt="logo">
                        </a>
                    </div>
                </nav>
            </div>
        </div>

        <div class="content-page rtl-page" style="margin: 0px;">
            <div class="container-fluid">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-lg-2">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div id="container_estados"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div id="container_lineas"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="card card-block card-stretch card-height">
                                <div class="card-body">
                                    <div id="container_estados"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- Page end  -->
                </div>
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
    <script src="../assets/js/backend-bundle.min.js"></script>

    <!-- Flextree Javascript-->
    <script src="../assets/js/flex-tree.min.js"></script>
    <script src="../assets/js/tree.js"></script>

    <!-- Table Treeview JavaScript -->
    <script src="../assets/js/table-treeview.js"></script>

    <!-- Masonary Gallery Javascript -->
    <script src="../assets/js/masonry.pkgd.min.js"></script>
    <script src="../assets/js/imagesloaded.pkgd.min.js"></script>

    <!-- Mapbox Javascript -->
    <script src="../assets/js/mapbox-gl.js"></script>
    <script src="../assets/js/mapbox.js"></script>

    <!-- Fullcalender Javascript -->
    <script src="../assets/vendor/fullcalendar/core/main.js"></script>
    <script src="../assets/vendor/fullcalendar/daygrid/main.js"></script>
    <script src="../assets/vendor/fullcalendar/timegrid/main.js"></script>
    <script src="../assets/vendor/fullcalendar/list/main.js"></script>

    <!-- Vectoe Map JavaScript -->
    <script src="../assets/js/vector-map-custom.js"></script>

    <!-- Chart Custom JavaScript 
        <script src="../assets/js/customizer.js"></script>-->

    <!-- Chart Custom JavaScript -->
    <script src="../assets/js/chart-custom.js"></script>

    <!-- slider JavaScript -->
    <script src="../assets/js/slider.js"></script>

    <!-- app JavaScript -->
    <script src="../assets/js/app.js"></script>

    <!-- Persistencia de datos Logitrack -->
    <!-- <script src="js/interval_data.js"></script> -->

    <script src="main.js?n=6"></script>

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