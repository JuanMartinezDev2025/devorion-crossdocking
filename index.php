<?php
// header('Location: main.php?inicio');
error_reporting(0);
session_start();
// if ($_SESSION['id_user'] != '') {
//     header('Location: main.php?inicio');
// } else {
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="Andres Camilo Rivera">
        <title>ORION - Login</title>

        <!-- Favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.png" />
        <link rel=icon href="assets/images/favicon.png" sizes="40x40" type="image/png">

        <link rel="stylesheet" href="assets/css/backend.min.css?v=1.0.2">
        <link rel="stylesheet" href="assets/vendor/@fortawesome/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css">
        <link rel="stylesheet" href="assets/vendor/remixicon/fonts/remixicon.css">
        <link rel="stylesheet" href="assets/vendor/@icon/dripicons/dripicons.css">

        <script src="https://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

        <!-- SweetAlert JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <link rel=icon href="assets/images/favicon.png" sizes="40x40" type="image/png">
        <!-- Custom fonts for this template-->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
    </head>

    <style>
        body {
            background: #DAD299;
            background: -webkit-linear-gradient(to right, #B0DAB9, #DAD299);
            background: linear-gradient(to right, #B0DAB9, #DAD299);
        }
    </style>

    <body>
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-1 rounded-lg mt-5">
                                    <div class="card-header text-center bold">
                                        <!-- <img src="assets/images/favicon.png" alt="Logo" height="30px" width="30px"> -->
                                        <img src="assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo" height="40px" width="200px">
                                        <!-- <img src="assets/images/logo-white.png" class="img-fluid rounded-normal darkmode-logo" alt="logo" height="40px" width="200px"> -->
                                    </div>
                                    <div class="card-body">
                                            <div class="form-group">
                                                <label for="inputEmailAddress">Usuario</label>
                                                <input class="form-control py-4" id="username" type="trxt" placeholder="Ingrese Usuario" autofocus>
                                            </div>
                                            <div class="form-group">
                                                <label for="inputPassword">Password</label>
                                                <input class="form-control py-4" id="password" type="password" placeholder="Ingrese Password" />
                                            </div>
                                            <!-- <div class="form-group">
                                                <div class="custom-control custom-checkbox"><input class="custom-control-input" id="rememberPasswordCheck" type="checkbox" /><label class="custom-control-label" for="rememberPasswordCheck">Recordar Datos</label></div>
                                            </div> -->
                                            <div class="form-group d-flex align-items-center">
                                                <input type="submit" class="btn btn-primary btn-user btn-block" onclick="check_login()" name="Guardar" value="Iniciar Sesion">
                                            </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="small">En caso de inconvenientes comunicarse con el Administrador</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
    </html>

    <script src="js/rutasArchivos.js"></script>
    <script src="js/login.js"></script>

    <!-- Flextree Javascript-->
    <script src="assets/js/flex-tree.min.js"></script>
    <script src="assets/js/tree.js"></script>

    <!-- Backend Bundle JavaScript -->
    <script src="assets/js/backend-bundle.min.js"></script>
    <!-- Flextree Javascript-->
    <script src="assets/js/flex-tree.min.js"></script>
    <script src="assets/js/tree.js"></script>

    <!-- Table Treeview JavaScript -->
    <script src="assets/js/table-treeview.js"></script>

    <!-- Vectoe Map JavaScript -->
    <script src="assets/js/vector-map-custom.js"></script>

    <!-- Chart Custom JavaScript -->
    <script src="assets/js/chart-custom.js"></script>
    <!-- Page level plugins -->
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script>
    localStorage.removeItem('menu_lateral_open');
    localStorage.removeItem('menu_lateral_group');
</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.min.js"></script>

<?php //} ?>