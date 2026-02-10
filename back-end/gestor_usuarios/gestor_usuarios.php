<?php


date_default_timezone_set('America/Bogota');
include('../../config/database.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$metodo = $_SERVER['REQUEST_METHOD'];

session_start();
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
$bodega = $_SESSION['bodega'];

if ($metodo == 'GET') {
    if (isset($_GET['consul_usuario'])) {
        $sql = "SELECT * FROM usuarios";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i = 0;
        foreach ($result as $key) {
            $id = $key['id_user'];

            $btn = "
                <button class='btn btn-primary btn-sm p-1 pl-2' data-toggle='modal' data-target='#modal_editar_usuario' onclick='set_usuario_editar($id)'><i class='fas fa-edit fa-lg'></i></button>
                <button class='btn btn-warning btn-sm p-1 pl-2' data-toggle='modal' data-target='#modal_clave_usuario' onclick='set_usuario_editar($id)'><i class='fas fa-unlock-alt fa-lg'></i></button>
                ";

            $resultarray[$i]['id_user'] = $key['id_user'];
            $resultarray[$i]['username'] = $key['username'];
            $resultarray[$i]['name_user'] = $key['name_user'];
            //$resultarray[$i]['correo'] = $key['correo'];
            $resultarray[$i]['telephone'] = $key['telephone'];
            $resultarray[$i]['bodega'] = $key['bodega'];
            // $resultarray[$i]['division'] = $key['division'];
            $resultarray[$i]['permisos_acceso'] = $key['permisos_acceso'];
            $resultarray[$i]['status'] = $key['status'];
            $resultarray[$i]['btn'] = $btn;

            $i++;
        }

        echo json_encode($resultarray);
    }

    if (isset($_GET['consul_usuario_id'])) {

        $id = $_GET['id'];

        $sql = "SELECT * FROM usuarios WHERE id_user = '$id'";
        $result = $mysqli->query($sql);
        $resultarray = array();

        $i = 0;
        foreach ($result as $key) {
            $resultarray[$i]['id_user'] = $key['id_user'];
            $resultarray[$i]['username'] = $key['username'];
            $resultarray[$i]['name_user'] = $key['name_user'];
            /*$resultarray[$i]['correo'] = $key['correo'];}*/
            $resultarray[$i]['telephone'] = $key['telephone'];
            $resultarray[$i]['bodega'] = $key['bodega'];
            // $resultarray[$i]['division'] = $key['division'];
            $resultarray[$i]['permisos_acceso'] = $key['permisos_acceso'];
            $resultarray[$i]['status'] = $key['status'];

            $i++;
        }

        echo json_encode($resultarray);
    }
}

if (isset($_GET['modulos_usuario'])) {
    $id = $_GET['id'];

    // 1. Obtener el rol del usuario
    $sql = "SELECT permisos_acceso FROM usuarios WHERE id_user = '$id'";
    $result = $mysqli->query($sql);
    $row = $result->fetch_assoc();
    $rol = $row ? $row['permisos_acceso'] : '';

    // 2. Módulos por defecto del rol
    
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
        'monitor3d_intexzona'
    ]
];
    $modulos_defecto = $modulosPorRol[$rol] ?? [];

    // 3. Módulos adicionales
    $sql = "SELECT modulo FROM modulos_permitidos WHERE id_user = '$id'";
    $result = $mysqli->query($sql);
    $modulos_adicionales = [];
    while ($row = $result->fetch_assoc()) {
        $modulos_adicionales[] = $row['modulo'];
    }

    // 4. Módulos ocultos/excluidos
    $sql = "SELECT modulo FROM modulos_excepciones WHERE id_user = '$id'";
    $result = $mysqli->query($sql);
    $modulos_ocultos = [];
    while ($row = $result->fetch_assoc()) {
        $modulos_ocultos[] = $row['modulo'];
    }

    // 5. Unir y restar
    $modulos_finales = array_unique(array_merge($modulos_defecto, $modulos_adicionales));
    $modulos_finales = array_diff($modulos_finales, $modulos_ocultos);

    echo json_encode(array_values($modulos_finales));
    exit;
}

if (isset($_POST['crear_usuario'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $nombre_usuario = $_POST['nombre_usuario'];
    /*$correo = $_POST['correo'];*/
    $telefono = $_POST['telefono'];
    $bodega = $_POST['bodega'];
    // $divisiones = implode(',', $_POST['division']);
    $nivel_permisos = $_POST['nivel_permisos'];

    $sql = "INSERT INTO `usuarios`(`id_user`, `username`, `password`, `name_user`, `telephone`, `bodega`, `permisos_acceso`, `status`, `clave_text`) VALUES 
        (null,'$usuario',MD5('$password'),'$nombre_usuario','$telefono','$bodega','$nivel_permisos','activo', '$password')";
    $result = $mysqli->query($sql);

    if ($result) {
        $new_id = $mysqli->insert_id;
        
        // --- Lógica de módulos ---
        $modulosPorRol = [ /* ...tu array de módulos por rol... */ ];
        $modulos_por_defecto = $modulosPorRol[$nivel_permisos] ?? [];
        $modulos_seleccionados = isset($_POST['modulos_permitidos']) && is_array($_POST['modulos_permitidos']) ? $_POST['modulos_permitidos'] : [];

        // Elimina excepciones anteriores (por si acaso)
        $mysqli->query("DELETE FROM modulos_excepciones WHERE id_user = '$new_id'");

        // Determina excepciones
        $modulos_ocultos = array_diff($modulos_por_defecto, $modulos_seleccionados);
        $modulos_agregados = array_diff($modulos_seleccionados, $modulos_por_defecto);

        foreach ($modulos_ocultos as $modulo) {
            $modulo = $mysqli->real_escape_string($modulo);
            $mysqli->query("INSERT INTO modulos_excepciones (id_user, modulo) VALUES ('$new_id', '$modulo')");
        }
       

        // Si el rol es personalizado, usa modulos_permitidos
        if ($nivel_permisos == 'Personalizado' || $nivel_permisos == 'Super Admin') {
            $mysqli->query("DELETE FROM modulos_permitidos WHERE id_user = '$new_id'");
            foreach ($modulos_seleccionados as $modulo) {
                $modulo = $mysqli->real_escape_string($modulo);
                $mysqli->query("INSERT INTO modulos_permitidos (id_user, modulo) VALUES ('$new_id', '$modulo')");
            }
        }
        echo 200;
    } else {
        echo 400;
    }
}
file_put_contents('debug_post.log', print_r($_POST, true));


if (isset($_POST['editar_usuario'])) {
    // ...tus datos...
    $id = $_POST['id_user'];
    $usuario = $_POST['username'];
    $nombre_usuario = $_POST['name_user'];
    /* $correo = $_POST['correo']; */
    $telefono = $_POST['telephone'];
    $bodega = $_POST['bodega'];
    // $division = isset($_POST['division']) ? (is_array($_POST['division']) ? implode(',', $_POST['division']) : $_POST['division']) : '';
    $nivel_permisos = $_POST['permisos_acceso'];
    $estado = $_POST['status'];

    $sql = "UPDATE `usuarios` SET 
                `username`='$usuario',
                `name_user`='$nombre_usuario',
                /*`correo`='$correo',*/
                `telephone`='$telefono',
                `bodega`='$bodega',
                /* `division`='$division',  */
                `permisos_acceso`='$nivel_permisos',
                `status`='$estado'
            WHERE `id_user`='$id'";
    file_put_contents('debug_sql.log', $sql . "\n", FILE_APPEND);

    // --- Lógica de módulos ---
    // 1. Consulta módulos por defecto del rol
    $modulosPorRol = [ /* ...tu array de módulos por rol... */ ];
    $modulos_por_defecto = $modulosPorRol[$nivel_permisos] ?? [];
    $modulos_seleccionados = isset($_POST['modulos_permitidos']) && is_array($_POST['modulos_permitidos']) ? $_POST['modulos_permitidos'] : [];

    // 2. Elimina excepciones anteriores
   $mysqli->query("DELETE FROM modulos_excepciones WHERE id_user = '$id'");

// Guarda los ocultos
if (isset($_POST['modulos_ocultos']) && is_array($_POST['modulos_ocultos'])) {
    foreach ($_POST['modulos_ocultos'] as $modulo) {
        $modulo = $mysqli->real_escape_string($modulo);
        $mysqli->query("INSERT INTO modulos_excepciones (id_user, modulo) VALUES ('$id', '$modulo')");
    }
}

// Elimina y guarda los adicionales
$mysqli->query("DELETE FROM modulos_permitidos WHERE id_user = '$id'");
if (isset($_POST['modulos_adicionales']) && is_array($_POST['modulos_adicionales'])) {
    foreach ($_POST['modulos_adicionales'] as $modulo) {
        $modulo = $mysqli->real_escape_string($modulo);
        $mysqli->query("INSERT INTO modulos_permitidos (id_user, modulo) VALUES ('$id', '$modulo')");
    }
}

    // Ejecutar la consulta de usuario
    $result = $mysqli->query($sql);

    if ($result) {
        echo 200;
    } else {
        echo 400;
    }
}

    

    if (isset($_POST['cambiar_clave'])) {

        $id = $_POST['id_clave'];
        $password = $_POST['nueva_clave'];

        $sql = "UPDATE `usuarios` SET 
                    `password`=MD5('$password'),
                    `clave_text`='$password'
                WHERE `id_user`='$id'";
        $result = $mysqli->query($sql);

        if (!$result) {
            echo 400;
        } else {
            echo 200;
        }
    }


