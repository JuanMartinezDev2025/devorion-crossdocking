
function consultar() {
    $(document).ready(function () {
        if ($.fn.dataTable.isDataTable('#list_pedidos')) {
            table.destroy();
            dataTable();
        } else {
            dataTable();
        }
    })
}

function modal_datos(pedido){
    $.get(`back-end/logitrack/modal_pedido.php?id_pedido=${pedido}`, function(response){
        o = JSON.parse(response);
        o.forEach(item => {
            let cod_pedido = document.getElementById('cod_pedido');
            cod_pedido.innerHTML = pedido;
            let cod_guia = document.getElementById('cod_guia');
            cod_guia.innerHTML = item.guia;
            let cod_cliente = document.getElementById('cod_cliente');
            cod_cliente.innerHTML = item.cod_cliente;
            let nom_cliente = document.getElementById('nom_cliente');
            nom_cliente.innerHTML = item.desc_cliente;
            let direccion = document.getElementById('direccion');
            direccion.innerHTML = item.direccion;
            let poblacion = document.getElementById('poblacion');
            poblacion.innerHTML = item.poblacion;
            let bodega = document.getElementById('bodega');
            bodega.innerHTML = item.bodega;
            let divicion = document.getElementById('divicion');
            divicion.innerHTML = item.divicion;
            let fecha_pedido = document.getElementById('fecha_pedido');
            fecha_pedido.innerHTML = item.fecha_pedido;
            let valor_declarado = document.getElementById('valor_declarado');
            valor_declarado.innerHTML = item.valor_declarado;
            let num_cajas = document.getElementById('num_cajas');
            num_cajas.innerHTML = item.num_cajas;
            let obs_vae = document.getElementById('obs_vae');
            obs_vae.innerHTML = item.obv_entrega;

            let fecha_registro = document.getElementById('fecha_registro');
            fecha_registro.innerHTML = item.fecha_registro;
            let fecha_apertura = document.getElementById('fecha_apertura');
            fecha_apertura.innerHTML = item.fecha_apertura;
            let fecha_terminacion = document.getElementById('fecha_terminacion');
            fecha_terminacion.innerHTML = item.fecha_terminacion;
            let fecha_salida = document.getElementById('fecha_salida');
            fecha_salida.innerHTML = item.fecha_salida;
            let fecha_asignacion = document.getElementById('fecha_asignacion');
            fecha_asignacion.innerHTML = item.fecha_asigna;
            let fecha_entrega = document.getElementById('fecha_entrega');
            fecha_entrega.innerHTML = item.fecha_entrega;
            let obser_entega = document.getElementById('obser_entega');
            obser_entega.innerHTML = item.obv_entrega;
        });
    });
}

//Intervalo de pedidos logitrack
function consul_logitrack(){
    $.get('back-end/logitrack/pedidos_logitrack.php', function(response){
        console.log(response);
        dataTable();
    });
}
// consul_logitrack();
// const intervalId = setInterval(consul_logitrack, 1000);

//Consultar all
function dataTable() {
    let pedidos_logitrack = '1';
    $.ajax({
        url: 'back-end/logitrack/logitrack.php',
        type: 'GET',
        data: { pedidos_logitrack },
        success: function (response) {

            let o = JSON.parse(response);
            console.log(o);

            let templete_start = `
            <table id="list_pedidos" class="hover table data-table table-striped table-bordered" cellspacing="0">
                <thead>
                    <tr>
                        <th>Guia</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Direccion</th>
                        <th>Bodega</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
            `;
            let template_end = `</tbody></table>`;
            let templete = ``;

            o.forEach(element => {
                templete += `
                <tr>
                    <td onclick="modal_ped_logi('${element.codigo_pedido}')">${element.guia}</td>
                    <td onclick="modal_ped_logi('${element.codigo_pedido}')">${element.codigo_pedido}</td>
                    <td onclick="modal_ped_logi('${element.codigo_pedido}')">${element.desc_cliente}</td>
                    <td onclick="modal_ped_logi('${element.codigo_pedido}')">${element.direccion}</td>
                    <td onclick="modal_ped_logi('${element.codigo_pedido}')">${element.bodega}</td>
                    <td>${element.estado}</td>
                </tr>
                `;
            });

            $('#tabla_logitrack').html(templete_start + templete + template_end);
            $('#list_pedidos').DataTable();
        }
    })
}

function modal_ped_logi(id_pedido) {
    console.log(id_pedido);
    modal_datos(id_pedido);
    $('#detalle_orden').modal("show");
}

function list_eventos() {
    let list = 0;
    $.ajax({
        url: 'back-end/eventos.php',
        type: 'GET',
        data: { list },
        success: function (response) {
            let datas = JSON.parse(response);
            //console.log(datas);
            let template = '<option value="">Seleccione Opcion......</option>';
            datas.forEach(data => {
                template += `
                <option value="${data.id}">${data.evento}</option>
                `
            });
            $('#evento').html(template);
        }
    })
}

function buscar(id) {
    let id_alumno = id;
    console.log(id_alumno)
    $('#id_alumno').val(id_alumno);
    $.ajax({
        url: 'back-end/alumnos.php',
        type: 'GET',
        data: { id_alumno },
        success: function (response) {
            let datas = JSON.parse(response);
            console.log(datas.alumno);
            $('#nombre_e').val(datas.alumno);
            $('#codigo_e').val(datas.codigo);
            $('#indice_e').val(datas.indice);
            $('#titulo_e').val(datas.titulo);
            $('#email_e').val(datas.email);
            $('#cupo_e').val(datas.cupo);

            $('#editar_alumno').modal("show");
        }
    })

}

function actualizar() {
    let cod = $('#codigo_e').val(), c_exp = $('#ciudad_exp_e').val(), indice = $('#indice_e').val(), error = '';
    let nom = $('#nombre_e').val(), titulo = $('#titulo_e').val(), email = $('#email_e').val(), cupo = $('#cupo_e').val(), id_alumno = $('#id_alumno').val();

    if (cod == '' || c_exp == '' || indice == '' || nom == '' || titulo == '' || email == '' || cupo == '') { error += 'error'; }
    let template = '';
    if (error != '') {
        template += `
        <div class="alert alert-danger" role="alert" id="alerta_add">
            <strong>Error!</strong> Faltan datos en el formulario
        </div>`;
        $('#result').html(template);
        setTimeout(function () { $('#alerta_add').alert('close'); }, 2000);
    } else {
        const postData = {
            id_alumno: id_alumno,
            nombre: nom,
            codigo_e: cod,
            ciudad_exp: c_exp,
            indice: indice,
            titulo: titulo,
            email: email,
            cupo: cupo
        };

        $.post('back-end/alumnos.php', postData, function (response) {
            consultar();
            $('#form_alumno').trigger('reset');
            //console.log(response)
            $('#resulte').html(response);
            setTimeout(function () { $('#alerta_add').alert('close'); $("#editar_alumno").modal("hide"); }, 2000);
        });
    }
}