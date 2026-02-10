function consul_usuarios() {
    $.get(`back-end/gestor_usuarios/gestor_usuarios.php?consul_usuario`, function (response) {

        console.log(response)

        let o = JSON.parse(response);

        $('#tabla_gestor_usuarios').DataTable({
            data: o,
            columns: [
                { data: 'id_user' },
                { data: 'username' },
                { data: 'name_user' },
                { data: 'telephone' },
                //{ data: 'correo' },
                { data: 'bodega' },
                 //{ 
                //data: 'division',
                //render: function(data, type, row) {
                //    return `<span class="division-cell">${data}</span>`;
                //}
                //},
                { data: 'permisos_acceso' },
                { data: 'status' },
                { data: 'btn' },
            ]
        });
    });
}


function crear_usuario() {
    console.log("Función crear_usuario llamada");
    let usuario = $('#usuario_crear').val();
    let nombre_usuario = $('#nombre_usuario_crear').val();
    // let correo = $('#correo_crear').val();
    let telefono = $('#telefono_crear').val();
    let bodega = $('#bodega_crear').val();
   // let divisions = $('#division_crear').val() || [];
    let nivel_permisos = $('#nivel_permisos_crear').val();
    let password = $('#password_crear').val();
      // Obtén los módulos permitidos seleccionados
    let modulos = [];
    $('#modulos_permitidos_crear .modulo-check:checked').each(function() {
        modulos.push($(this).val());
    });

    console.log("Módulos seleccionados:", modulos); // <-- Depuración


    $.post(`back-end/gestor_usuarios/gestor_usuarios.php`, {
        usuario: usuario,
        password: password,
        nombre_usuario: nombre_usuario,
        // correo: correo,
        telefono: telefono,
        bodega: bodega,
       // division: divisions,
        nivel_permisos: nivel_permisos,
        crear_usuario: true,
        modulos_permitidos: modulos // <-- agrega esto

    }, async function (response) {
        console.log("Respuesta del backend:", response); // <-- Depuración


        console.log(response)

        let o = parseInt(response);

        if (o == 200) {
            await Swal.fire({
                title: "Usuario Creado",
                icon: "success"
            });
            location.reload();
        } else {
            Swal.fire({
                title: "Error al Crear Usuario",
                icon: "error"
            });
        }
    });
}

function editar_usuario() {
    let rol = $('#nivel_permisos_editar').val();
    let modulos_por_defecto = modulosPorRol[rol] || [];
    let modulos_seleccionados = [];
    $('#modulos_permitidos_editar .modulo-check:checked').each(function() {
        modulos_seleccionados.push($(this).val());
    });

    // Calcula los arrays
    let modulos_ocultos = modulos_por_defecto.filter(m => !modulos_seleccionados.includes(m));
    let modulos_adicionales = modulos_seleccionados.filter(m => !modulos_por_defecto.includes(m));
    console.log("Rol seleccionado:", rol);
    console.log("Módulos por defecto del rol:", modulos_por_defecto);
    console.log("Módulos seleccionados:", modulos_seleccionados);
    console.log("Módulos ocultos:", modulos_ocultos);
    console.log("Módulos adicionales:", modulos_adicionales);
    let datos = {
        editar_usuario: true,
        id_user: $('#id_editar').val(),
        username: $('#usuario_editar').val(),
        name_user: $('#nombre_usuario_editar').val(),
        // correo: $('#correo_editar').val(),
        telephone: $('#telefono_editar').val(),
        bodega: $('#bodega_editar').val(),
        //division: $('#division_editar').val(),
        permisos_acceso: rol,
        status: $('#estado_editar').val(),
        modulos_ocultos: modulos_ocultos,         // <-- enviar ocultos
        modulos_adicionales: modulos_adicionales  // <-- enviar adicionales
    };

       console.log("Datos enviados al backend:", datos); // <-- LOG IMPORTANTE
    $.ajax({
        url: 'back-end/gestor_usuarios/gestor_usuarios.php',
        method: 'POST',
        data: datos,
        success: async function (response) {
            console.log("Respuesta del backend:", response); // <-- LOG IMPORTANTE
            

            let o = parseInt(response);

            if (o === 200) {
                console.log("Usuario editado correctamente");
                await Swal.fire({
                    
                    title: "Usuario Editado",
                    icon: "success"
                });
                location.reload();
            } else {
                console.log("Error al editar usuario:", response);
                Swal.fire({
                    title: "Error al Editar Usuario",
                    text: `Respuesta: ${response}`,
                    icon: "error"
                });
            }
        },
        error: function () {
            console.log("Error en la petición AJAX"); 
            Swal.fire({
                title: 'Error',
                text: 'No se pudo enviar la información al servidor.',
                icon: 'error'
            });
        }
    });
}


function  set_usuario_editar(id) {
    $.ajax({
        url: `back-end/gestor_usuarios/gestor_usuarios.php?consul_usuario_id=true&id=${id}`,
        method: 'GET',
        success: function (response) {
            let datos = JSON.parse(response)[0];

            // Llenar los campos del formulario con los datos del usuario
            $('#id_editar').val(datos.id_user);
            $('#usuario_editar').val(datos.username);
            $('#nombre_usuario_editar').val(datos.name_user);
            // $('#correo_editar').val(datos.correo);
            $('#telefono_editar').val(datos.telephone);
            $('#bodega_editar').val(datos.bodega);
            //$('#division_editar').val(datos.division.split(',')); // Asumiendo que es un select multiple
            $('#nivel_permisos_editar').val(datos.permisos_acceso);
            $('#estado_editar').val(datos.status);


            $.get(`back-end/gestor_usuarios/gestor_usuarios.php?modulos_usuario=true&id=${id}`, function(modulos) {
                console.log("Módulos recibidos del backend:", modulos); 
                let modulosArray = JSON.parse(modulos);
                $('.modulo-check').prop('checked', false);
                modulosArray.forEach(function(modulo) {
                    $(`.modulo-check[value="${modulo}"]`).prop('checked', true);
                });
            });
        },

        
        error: function () {
            Swal.fire({
                title: 'Error',
                text: 'No se pudo cargar la información del usuario.',
                icon: 'error'
            });
        }
    });
}

function nueva_clave() {

    let id_clave = $('#id_clave').val();
    let nueva_clave = $('#nueva_clave').val();

    $.post(`back-end/gestor_usuarios/gestor_usuarios.php`, {
        id_clave,
        nueva_clave,
        cambiar_clave: true
    }, async function (response) {

        console.log(response)

        let o = parseInt(response);

        if (o == 200) {
            await Swal.fire({
                title: "Clave Actualizada",
                icon: "success"
            });
            location.reload();
        } else {
            Swal.fire({
                title: "Error al actualizar la clave",
                icon: "error"
            });
        }
    });
}



const modulosPorRol = {
    "Super Admin Transporte": [
        "logitrack", "solistica", "landfast", "coordinadora",
        "listar_pedidos", "leer_bulto_varios", "leer_bulto_solo",
        "cambio_agencia", "unificar_remesa", "gestor_rutas",
        "crossdocking_pedidos", "crossdocking_print", "crossdocking_expedir",
        "crossdocking_report", "crossdocking_traslado", "crossdocking_recepcion"
    ],
    "Auxiliar Despacho": [
        "listar_pedidos", "leer_bulto_varios", "leer_bulto_solo"
    ],
    "Super Admin Operaciones": [
        "verificador", "ges_ciu", "orden_transporte", "verificador_r",
        "inventarios", "gestor_novedades_invent", "ingresa_toma"
    ],
    "Auxiliar Almacen": [
        "verficar_bulto", "informe_bulto", "reporte_error", "ingresa_toma"
    ],
    "Auxiliar Recepciones": [
        "verificador_r"
    ],
    "Analista Operaciones": [
        "verificador", "ges_ciu", "orden_transporte"
    ],
    "Super Admin TI": [
        "unificar_remesa", "inventarios", "ingresa_toma", "logitrack", "solistica", "landfast", "file_gral", "file_landfast",
        "coordinadora", "leer_bulto_varios", "leer_bulto_solo", "listar_pedidos", "verificador", "verificador_r", "ges_ciu",
        "cargue_importe", "verficar_bulto", "cambio_agencia", "integra_cosmetica", "pedidos_internos", "pedidos_percos",
        "recep_percos", "movimi_percos", "devolu_percos", "stock_percos", "articulos_pedIn", "destinatarios_pedIn",
        "maestras_pedIn", "pedidos_pedIn", "recepciones_pedIn", "gestor_rutas", "detalles_tabla", "gestor_usuarios",
        "gestor_novedades_invent", "orden_transporte", "estados_calidad", "tipos_productos", "crossdocking_pedidos",
        "crossdocking_print", "crossdocking_expedir", "crossdocking_report", "crossdocking_traslado", "crossdocking_recepcion",
        "monitor3d_alsacia", "monitor3d_celta", "monitor3d_intexzona"
    ],
    "Super Admin": [
        // Este rol usa los módulos permitidos personalizados, pero puedes agregar todos si lo deseas
        "verificador", "verificador_r", "ges_ciu", "orden_transporte", "gestor_usuarios", "gestor_rutas",
        "gestor_novedades_invent", "detalles_tabla", "cargue_importe", "verficar_bulto", "informe_bulto",
        "reporte_error", "inventarios", "ingresa_toma", "listar_pedidos", "leer_bulto_varios", "leer_bulto_solo",
        "coordinadora", "logitrack", "solistica", "landfast", "file_gral", "file_landfast", "cambio_agencia",
        "integra_cosmetica", "pedidos_internos", "pedidos_percos", "recep_percos", "movimi_percos", "devolu_percos",
        "stock_percos", "articulos_pedIn", "destinatarios_pedIn", "maestras_pedIn", "pedidos_pedIn", "recepciones_pedIn",
        "crossdocking_pedidos", "crossdocking_print", "crossdocking_expedir", "crossdocking_report", "crossdocking_traslado",
        "crossdocking_recepcion", "monitor3d_alsacia", "monitor3d_celta", "monitor3d_intexzona", "estados_calidad", "tipos_productos"
    ],
    "Bulto": [
        "verficar_bulto", "informe_bulto", "reporte_error"
    ],
    "inventario": [
        "ingresa_toma"
    ],
    "Cliente": [
        "consul_bulto"
    ],
    "integraciones": [
        "integra_cosmetica", "pedidos_internos"
    ],
    "integraciones_comstik": [
        "pedidos_percos", "recep_percos", "movimi_percos", "devolu_percos", "stock_percos",
        "articulos_pedIn", "destinatarios_pedIn", "maestras_pedIn", "pedidos_pedIn", "recepciones_pedIn"
    ]
    // Agrega otros roles personalizados si los tienes en tu sistema
};


$(document).ready(function() {
    $('#btn_editar_usuario').on('click', function() {
        console.log('Botón editar presionado');
        editar_usuario();
    });
       // Aquí agregas el evento para los checks de grupo
    $('#modulos_permitidos_editar').on('change', '.modulo-check-group', function() {
        let group = $(this).data('group');
        let checked = $(this).prop('checked');
        $('.modulo-check.' + group).prop('checked', checked);
    });
        $('#modulos_permitidos_crear').on('change', '.modulo-check-group', function() {
        let group = $(this).data('group');
        let checked = $(this).prop('checked');
        $('.modulo-check.' + group).prop('checked', checked);
    });

    $('#nivel_permisos_crear').on('change', function() {
        let rol = $(this).val();
        $('#modulos_permitidos_crear .modulo-check').prop('checked', false);
        if (modulosPorRol[rol]) {
            modulosPorRol[rol].forEach(function(modulo) {
                $('#modulos_permitidos_crear .modulo-check[value="' + modulo + '"]').prop('checked', true);
            });
        }
    });

    // Marcar módulos del usuario al EDITAR
    window.set_usuario_editar = function(id) {
        $.ajax({
            url: `back-end/gestor_usuarios/gestor_usuarios.php?consul_usuario_id=true&id=${id}`,
            method: 'GET',
            success: function (response) {
                let datos = JSON.parse(response)[0];
                $('#id_editar').val(datos.id_user);
                $('#usuario_editar').val(datos.username);
                $('#nombre_usuario_editar').val(datos.name_user);
                // $('#correo_editar').val(datos.correo);
                $('#telefono_editar').val(datos.telephone);
                $('#bodega_editar').val(datos.bodega);
                //$('#division_editar').val(datos.division.split(','));
                $('#nivel_permisos_editar').val(datos.permisos_acceso);
                $('#estado_editar').val(datos.status);

                // Marcar los módulos que tiene el usuario
                $.get(`back-end/gestor_usuarios/gestor_usuarios.php?modulos_usuario=true&id=${id}`, function(modulos) {
                        console.log(modulos);

                    let modulosArray = JSON.parse(modulos);
                    $('#modulos_permitidos_editar .modulo-check').prop('checked', false);
                    modulosArray.forEach(function(modulo) {
                        $('#modulos_permitidos_editar .modulo-check[value="' + modulo + '"]').prop('checked', true);
                    });
                });
            },
            error: function () {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo cargar la información del usuario.',
                    icon: 'error'
                });
            }
        });
    };
    $('#modulos_permitidos_crear').on('change', '.modulo-check[value="inventarios"]', function() {
        if ($(this).is(':checked')) {
            $('#modulos_permitidos_crear .modulo-check[value="gestor_novedades_invent"]').prop('checked', true);
        }
    });

    // Vincular inventarios con gestor_novedades_invent en EDITAR
    $('#modulos_permitidos_editar').on('change', '.modulo-check[value="inventarios"]', function() {
        if ($(this).is(':checked')) {
            $('#modulos_permitidos_editar .modulo-check[value="gestor_novedades_invent"]').prop('checked', true);
        }
    });
    // Si cambias el rol en editar, marca los módulos por defecto del nuevo rol
    $('#nivel_permisos_editar').on('change', function() {
        let rol = $(this).val();
        $('#modulos_permitidos_editar .modulo-check').prop('checked', false);
        if (modulosPorRol[rol]) {
            modulosPorRol[rol].forEach(function(modulo) {
                $('#modulos_permitidos_editar .modulo-check[value="' + modulo + '"]').prop('checked', true);
            });
        }
    });
});




