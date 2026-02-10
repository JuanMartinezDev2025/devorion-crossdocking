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

function genera_despacho(){
    let fecha_ini = $('#fecha_ini').val();
    let fecha_fin = $('#fecha_fin').val();
    let agencia = $('#agencia').val();
    //console.log("bn")
    window.open('back-end/informe_bulto/informe_despachos.php?fd='+fecha_ini+'&fh='+fecha_fin+'&agencia='+agencia, '_blank');
}

function lista_integra(){
    let fecha_ini = $('#fecha_ini').val();
    let fecha_fin = $('#fecha_fin').val();
    let agencia = $('#agencia').val();
    //console.log("bn")
    window.open('back-end/informe_bulto/informe_integra_solistica.php?fd='+fecha_ini+'&fh='+fecha_fin+'&agencia='+agencia, '_blank');
}

function consul_pedidos() {

    let agencia = $('#agencia').val();
    let estado = $('#estado').val();
    let fecha_ini = $('#fecha_ini').val();
    let fecha_fin = $('#fecha_fin').val();

    if (estado === 'cerrado') {
        $('#integrar_boton').show();
    } else {
        $('#integrar_boton').hide();
    }
    
    if(estado !== 'lectura'){
        $('#lista_despachos').show();
    }

    $.get(`back-end/listar_pedidos/listar_pedidos.php?agencia=${agencia}&estado=${estado}&fecha_ini=${fecha_ini}&fecha_fin=${fecha_fin}`, async function (response) {
        let templete = `
        <table id="tabla_lista" class="table table-striped table-bordered" style="font-size:10px;">
            <thead>
                <tr>
                    ${estado == 'cerrado' ? '<th>Check Despacho</th>' : '<th></th>'}
                    <th>Codigo Bulto</th>
                    <th>Remesa</th>
                    <th>Cliente</th>
                    <th>Agencia</th>
                    <th>Direccion</th>
                    <th>Cajas Sistema</th>
                    <th>Cajas fisica</th>
                    <th>Estado</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>`;
        let body = ``;
        let templete_end = `</tbody></table>`;

        let o = JSON.parse(response);
        console.log(o);

        o.forEach(item => {

            let boton = `<button class="btn btn-success btn-sm" data-toggle="modal" data-target="#bultos_pedido" onclick="ver_bultos('${item.cod_pedido}','${item.agencia}')">Bultos</button>`;

            let integracion_active = '';
            if (item.confirmacion_pedido == 'Cerrado') {
                integracion_active = '';
            } else {
                integracion_active = 'disabled';
            }
            
            let boton_integracion = `<button class="btn btn-info btn-sm ${integracion_active}" onclick="integrar_individual(${item.id_cons})">Despachar</button>`;
            let check_integracion = `<input type="checkbox" checked ${estado == 'cerrado' ? '' : 'disabled'} value="${item.id_cons}">`;

            body += `
            <tr>
                <td>${check_integracion}</td>
                <td>${item.cod_pedido}</td>
                <td>${item.remesa}</td>
                <td>${item.cliente}</td>
                <td>${item.agencia}</td>
                <td>${item.direccion}</td>
                <td>${item.cajas_sistema}</td>
                <td>${item.cajas_fisica}</td>
                <td>${item.confirmacion_pedido}</td>
                <td>${boton}</td>
                <td>${boton_integracion}</td>
            </tr>`;
        });

        await $('#tabla_lista_pedidos').html(templete + body + templete_end);
        await $('#tabla_lista').DataTable({
            language: {
                url: "./js/es.json"
            },
            dom: 'Bfrtip',
            buttons: [
                'csv', 'excel', 'pdf', 'print'
            ]
        });
    });

    $('#container_tabla_pedidos').show();
}

function lista_despachos(){
    
    let agencia = $('#agencia').val();
    let estado = $('#estado').val();
    let fecha_ini = $('#fecha_ini').val();
    let fecha_fin = $('#fecha_fin').val();
    
    window.open(`back-end/pdf_despachos/pdf.php?agencia=${agencia}&estado=${estado}&fecha_ini=${fecha_ini}&fecha_fin=${fecha_fin}`);
    
}

function ver_bultos(pedido, agencia) {

    $.get(`back-end/listar_pedidos/listar_pedidos.php?cod_pedido=${pedido}&agencia=${agencia}`, function (response) {
        let templete = `
        <table class="table data-table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Codigo Pedido</th>
                    <th>Agencia</th>
                    <th>Codigo Bulto</th>
                    <th>Num. Bulto</th>
                </tr>
            </thead>
            <tbody>`;
        let body = ``;
        let templete_end = `</tbody></table>`;

        let o = JSON.parse(response);
        console.log(o);

        o.forEach(item => {

            body += `
            <tr>
                <td>${item.cod_pedido}</td>
                <td>${item.agencia}</td>
                <td>${item.cod_bulto}</td>
                <td>${item.num_bulto}</td>
            </tr>`;
        });

        $('#table_bultos_pedidos').html(templete + body + templete_end);
    });

}

function integrar_seleccion() {

    var integracion = new Array();
    $('input[type=checkbox]:checked').each(function () {
        integracion.push($(this).val());
    });

    if (integracion.length == 0) {
        Swal.fire('No hay pedidos para despachar.', '', 'error')
    } else {
        fetch(`back-end/listar_pedidos/listar_pedidos.php`, {
            method: 'PUT',
            body: JSON.stringify({
                integracion: integracion
            }),
            Headers: {
                Accept: 'application/json',
                'Content-Type': 'text/html'
            }
        })
            .then((response) => response.text())
            .then((responseData) => {
                console.log(responseData);
                consul_pedidos();
                Swal.fire('Se despachan los pedidos con exito', '', 'success')
            })
            .catch((error) => {
                console.error('error', error)
            });
    }
}

function integrar_individual(id_cons) {
    fetch(`back-end/listar_pedidos/listar_pedidos.php`, {
        method: 'PUT',
        body: JSON.stringify({
            id_cons: id_cons
        }),
        Headers: {
            Accept: 'application/json',
            'Content-Type': 'text/html'
        }
    })
        .then((response) => response.text())
        .then((responseData) => {
            console.log(responseData);
            consul_pedidos();
            Swal.fire('Se despachan los pedidos con exito', '', 'success')
        })
        .catch((error) => {
            console.error('error', error)
        });
}