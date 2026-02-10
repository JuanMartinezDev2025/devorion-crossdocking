


const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
})

function consul_inventario() {
    let cod_inventario = $('#cod_inventario').val();

    $.get(`back-end/inventarios/inventarios.php?cod_inventario=${cod_inventario}`, function (resp) {
        let template = ``;
        let o = JSON.parse(resp);
        console.log(o);
        template += `<div class="alert alert-${o.alerta}" role="alert" id="alerta_add"><b>${o.msg}</b></div>`;
        $('#result').html(template);

        setTimeout(() => {
            $('#result').html('');
        }, 3000);

        if (o.status === 1) {
            lineas_inv(cod_inventario);
        }
    });
}

function lineas_inv(id) {

    let cod_inv = id;
    $.get(`back-end/inventarios/inventarios.php?lin_inventario=${cod_inv}`, async function (resp) {
        let template = `
        <table id="tabla_lista" class="table table-striped table-bordered" style="font-size:10px;">
            <thead>
                <tr>
                    <th>Asignar</th>
                    <th>S</th>
                    <th>Codart</th>
                    <th>Desart</th>
                    <th>Codubi</th>
                    <th>Codmat</th>
                    <th>Lote</th>
                    <th>Cant</th>
                    <th>Recep</th>
                    <th>Estado</th>
                    <th>Bodega</th>
                </tr>
            </thead>
            <tbody>`;
        let body = ``;
        let template_end = `</tbody></table>`;
        let o = JSON.parse(resp);
        console.log(o);

        let i = 0;

        o.forEach(item => {
            body += `
            <tr>
                <td>${item.check}</td>
                <td>${item.seq}</td>
                <td>${item.codart}</td>
                <td>${item.desart}</td>
                <td>${item.codubi}</td>
                <td>${item.codmat}</td>
                <td>${item.codlot}</td>
                <td>${item.cantidad}</td>
                <td>${item.codrecep}</td>
                <td>${item.status}</td>
                <td>${item.bodega}</td>
            </tr>`;

            if (item.base_status == '1000') {
                i++;
            }
        });

        if (o.length == i) {
            $('#container_invent_final').show();
        }

        await $('#container_tabla_lista').html('');
        await $('#container_tabla_lista').html(template + body + template_end);
        $('#tabla_lista').DataTable({
            language: {
                url: "./js/es.json"
            },
            order: [[1, 'asc']]
        });
    });
}

function lista_usuario_asignar() {

    $('#usuario_asignar').html('');

    $.get(`back-end/inventarios/inventarios.php?lista_usuarios_asignar`, function (response) {
        let o = JSON.parse(response);
        console.log(o)

        let body = `<option value="">Seleccione</option>`;

        o.forEach(item => {
            body += `<option value="${item.username}">${item.name_user}</option>`;
        });

        $('#usuario_asignar').html(body);
    });
}

function procesar_usuario_asignar() {
    let usuario_asignar = $('#usuario_asignar').val();

    var inventario = new Array();
    $('input[type=checkbox]:checked').each(function () {
        inventario.push($(this).val());
    });

    $.post(`back-end/inventarios/inventarios.php`, { usuario_asignar, inventario }, function (response) {

        console.log(response);
        let o = parseInt(response);

        if (o == 200) {
            Toast.fire({
                icon: "success",
                title: "Se cerro la ruta exitosamente"
            });
            $('#modal_asignar').modal('hide');
            consul_inventario();
        } else {
            Toast.fire({
                icon: "error",
                title: "Error al realizar la asignacion"
            });
        }
    });
}

//Operaciones
//Funcionalidad para el ingreso de la toma
function consulta_toma() {

    $('#tabla_2').hide();

    let cod_toma = 1;
    $.get(`back-end/inventarios/inventarios.php?cod_toma=${cod_toma}`, function (resp) {

        if (resp == '0') {
            $('#tabla_1').hide();
            let template = `
            <div class="alert alert-warning" role="alert">
                <b>NO SE ENCONTRARON DATOS</b>
            </div>`;
            $('#result').html(template);
        }

        let template = ``;
        let o = JSON.parse(resp);
        console.log(o);
        $("#codinvet").html(o.codinve);
        $("#codubit").html(o.codubi);
        $("#codinve").val(o.codinve);
        $("#codubi").val(o.codubi);
    });
}

function confirma_matricula() {

    let codmat = $("#codmat").val();
    let codubi = $("#codubi").val();
    let codinvf = $("#codinve").val();
    if (codmat !== '') {
        $('#tabla_1').hide();
        $('#tabla_2').show();
        $.get(`back-end/inventarios/inventarios.php?codmat=${codmat}&codubi=${codubi}&codinvf=${codinvf}`, function (resp) {
            let template = ``;
            let o = JSON.parse(resp);
            console.log(o);
            $("#dato1").html(o.codart);
            $("#dato2").html(o.desart);
            $("#dato3").html(o.codlot);
            $("#estado").val(o.status);
            $("#id_cons").val(o.id_toma);
        });
    }
}

function enviar_toma() {
    let id_cons = $('#id_cons').val();
    let estado = $('#estado').val();
    let canti = $('#canti').val();
    let enviar_toma = 'all';

    if (canti == '' || Number.isInteger(canti)) {
        Toast.fire({
            icon: "error",
            title: "El valor ingresado es negativo o esta vacio, por favor verificar"
        });
    } else {
        $.post(`back-end/inventarios/inventarios.php`, { enviar_toma, id_cons, estado, canti }, function (response) {
            console.log(response);

            let o = parseInt(response);

            if (o == 200) {
                Toast.fire({
                    icon: "success",
                    title: "Se cerro la ruta exitosamente"
                });
                location.reload();
            } else {
                Toast.fire({
                    icon: "error",
                    title: "Error al realizar la asignacion"
                });
            }
        });
    }
}