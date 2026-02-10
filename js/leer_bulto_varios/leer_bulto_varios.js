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

async function insertar_bulto() {

    Swal.fire({
        title: 'Cargando...',
        html: 'Espere un momento por favor.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    let bultocode = $("#bultocode").val();

    if (bultocode == '') {
        Toast.fire({
            icon: 'error',
            title: 'Codigo de bulto no encontrada'
        });
        Swal.close();
    } else {

        // $.get(`back-end/leer_bultos/leer_bultos.php?bulto_repetido=${postdata.num_bulto}&cod_pedido_b=${peticion_bulto}`, function (response) {
        await $.get(`back-end/leer_bultos_varios/leer_bultos_varios.php?bulto_repetido=${bultocode}`, async function (response) {
            let bulto = parseInt(response);

            if (bulto == 200) {
                await datos_bultos(bultocode);
                // await Toast.fire({
                //     icon: 'success',
                //     title: 'Bulto leido'
                // });
            } else {
                await Swal.close();
                await Toast.fire({
                    icon: 'error',
                    title: 'El bulto se encuentra ya ingresado en el pedido actual'
                });

            }
        });
    }
}

async function datos_bultos(bultocode) {

    document.getElementById("bultocode").focus();
    $("#bultocode").val('');

    //Bulto de prueba 183001226992490363
    await $.post(`back-end/leer_bultos_varios/leer_bultos_varios.php`, { bultocode }, async function (response) {
        let bulto = parseInt(response);
        console.log(response);

        if (bulto == 200) {
            await call_data();
            await Toast.fire({
                icon: 'success',
                title: 'Bulto ingresado'
            });

        } else if (bulto == 300) {
            await Toast.fire({
                icon: 'error',
                title: 'La cantidad total de bultos es menor o igual a 20, por favor ingreselos de forma individual'
            });
            await Swal.close();
        } else {
            await Toast.fire({
                icon: 'error',
                title: 'El bulto se encuentra ya ingresado en el pedido actual'
            });
        }
    });
}

function call_data() {
    $.get(`back-end/leer_bultos_varios/leer_bultos_varios.php?bulto_abierto=a`, function (response) {

        let o = JSON.parse(response);
        console.log(o);

        //Tabla datos del pedido
        let templete = `
        <table id="tabla_pedido" class="table table-striped table-bordered" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Remesa</th>
                    <th>Cliente</th>
                    <th>Agencia</th>
                    <th>Cajas sistema</th>
                    <th>Cajas fisicas</th>
                    <th>Cierre</th>
                    <th>Total Bultos</th>
                </tr>
            </thead>
            <tbody>`;
        let fin_templete = `</tbody></table>`;
        let body = '';

        o.forEach(item => {
            body += `
            <tr>
                <td>${item.cod_pedido}</td>
                <td>${item.remesa}</td>
                <td>${item.cliente}</td>
                <td>${item.agencia}</td>
                <td>${item.cajas_sistema}</td>
                <td>${item.cajas_fisica}</td>
                <td>${item.boton}</td>
                <td>${item.boton_todos}</td>
            </tr>`;
        })
        $('#tabla_pedido_span').html(templete + body + fin_templete);
    });
}

async function cerrar_pedido(id_pedido, estado_pedido) {

    $('#id_pedido').val(id_pedido);

    await $.get(`back-end/leer_bultos_solo/leer_bultos_solo.php?lista_rutas=all`, async function (response) {
        console.log(response);

        let o = JSON.parse(response);
        let templete = ``;

        switch (estado_pedido) {
            case 0:
                templete += `
                    <strong>Observaciones inconveniente de cierre</strong>
                    <select id="observaciones_pedido" class="form-control">
                        <option value="">Seleccione</option>
                        <option value="Volumetria">Volumetria</option>
                        <option value="Reempaque">Reempaque</option>
                        <option value="Solicitud de Cliente">Solicitud de Cliente</option>
                    </select><br>
                    <strong>Ruta Pedido</strong>
                    <select id="ruta_pedido" class="form-control">
                        <option value="">Seleccione</option>`;

                o.forEach(element => {
                    templete += `<option value="${element.ruta}">${element.ruta}</option>`;
                });

                templete += `</select>`

                $('#cerrar_pedido_content').html(templete);

                break;

            case 1:
                templete += `
                <h1>Las cajas se registran completas</h1>
                <br>
                <strong>Ruta Pedido</strong>
                <select id="ruta_pedido" class="form-control">
                    <option value="">Seleccione</option>`;

                o.forEach(element => {
                    templete += `<option value="${element.ruta}">${element.ruta}</option>`;
                });

                templete += `</select>`

                $('#cerrar_pedido_content').html(templete);

                break;
        }
    });

}

function cerrar_pedido_accion() {

    let id_pedido = $('#id_pedido').val();
    let observaciones_pedido = $('#observaciones_pedido').val();
    if (observaciones_pedido == null) {
        observaciones_pedido = '';
    }

    let locacion_valor_declarado = $('#locacion_valor_declarado').val();

    let cambio_agencia = $('#cambio_agencia').val();

    let ruta_pedido = $('#ruta_pedido').val();
    let valor_declarado_cierre_pedido = $('#valor_declarado_cierre_pedido').val();

    fetch(`back-end/leer_bultos_varios/leer_bultos_varios.php`, {
        method: 'PUT',
        body: JSON.stringify({
            id_pedido: id_pedido,
            observacion: observaciones_pedido,
            ruta_pedido: ruta_pedido,
            cambio_agencia: cambio_agencia,
            locacion_valor_declarado: locacion_valor_declarado,
            valor_declarado_cierre_pedido: valor_declarado_cierre_pedido,
            cerrar_pedido: '1'
        }),
        Headers: {
            Accept: 'application/json',
            'Content-Type': 'text/html'
        }
    })
        .then((response) => response.text())
        .then((responseData) => {
            console.log(responseData);
            let resp = parseInt(responseData);

            if (resp == 200) {
                location.reload();
                Toast.fire({
                    icon: 'success',
                    title: 'Actualizacion de estado de tarea'
                });
            } else if (resp == 300) {
                Toast.fire({
                    icon: 'error',
                    title: 'La ruta seleccionada ya tiene una agencia asignada y no corresponde a la seleccionada'
                });
            } else if (resp == 400) {
                Toast.fire({
                    icon: 'error',
                    title: 'Error de actualizacion de estado'
                });
            }

        })
        .catch((error) => {
            console.error('error', error)
        });
}

function id_total_bultos(id_pedido) {
    $('#id_pedido').val(id_pedido);
}

function cambiar_estado_pedido() {

    let id_pedido = $('#id_pedido').val();
    let num_fisicas = $('#num_fisicas').val();

    console.log(num_fisicas)

    if (num_fisicas == '' || num_fisicas == '0') {
        Toast.fire({
            icon: 'error',
            title: 'Ingrese un numero de cajas fisicas valido'
        });
    } else {

        Swal.fire({
            title: 'Cargando...',
            html: 'Espere un momento por favor.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(`back-end/leer_bultos_varios/leer_bultos_varios.php`, {
            method: 'PUT',
            body: JSON.stringify({
                id_pedido: id_pedido,
                num_fisicas: num_fisicas,
                cargue_masivo: '1'
            }),
            Headers: {
                Accept: 'application/json',
                'Content-Type': 'text/html'
            }
        })
            .then((response) => response.text())
            .then(async (responseData) => {
                console.log(responseData);

                let resp = parseInt(responseData);

                if (resp == 200) {
                    $('#cargar_bulto_total').modal('hide');

                    await call_data();
                    Toast.fire({
                        icon: 'success',
                        title: 'Actualizacion de pedido'
                    });
                    await Swal.close();
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: 'Error de actualizacion de estado'
                    });
                }

            })
            .catch((error) => {
                console.error('error', error)
            });
    }
}

function calculo_valor_declarado(tipo_ruta) {

    let id_pedido = $('#id_pedido').val();
    let valor_factura = $('#valor_factura').val();

    $.get(`back-end/leer_bultos_solo/leer_bultos_varios.php?id_pedido_vd=${id_pedido}&tipo_ruta=${tipo_ruta}&cal_vd=all&valor_factura=${valor_factura}`, function (response) {

        console.log(response)

        $("#valor_declarado_cierre_pedido").val(response);

    });
}