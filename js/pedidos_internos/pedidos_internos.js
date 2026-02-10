function datos_internos() {
    $.get(`back-end/pedidos_internos/pedidos_internos.php?pedidos_internos=active`, async function (resp) {

        let o = JSON.parse(resp);
        console.log(o);

        let templete = `
        <table id="tabla_internos_cons" class="table table-striped table-bordered" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Estado</th>
                    <th>Pedido</th>
                    <th>Año</th>
                    <th>Codigo Cliente</th>
                    <th>Descripcion Cliente</th>
                    <th>Direccion</th>
                    <th>Fecha de Captura</th>
                    <th>Estado</th>
                    <th>Respuesta</th>
                    <th>Fecha de Proceso</th>
                </tr>
            </thead>
        <tbody>`;
        let fin_templete = `</tbody></table>`;
        let body = ``;
        o.forEach(element => {

            body += `
            <tr>
                <td>${element.ID_CONS}</td>
                <td>${element.boton_estado}</td>
                <td>${element.PEDIDO}</td>
                <td>${element.ANO}</td>
                <td>${element.CODCLI}</td>
                <td>${element.DESCLI}</td>
                <td>${element.DIRECCION}</td>
                <td>${element.FECCAP}</td>
                <td>${element.STATUS}</td>
                <td>${element.RESPONSE}</td>
                <td>${element.FECHA_PROCESO}</td>
            </tr>`;
        });
        $('#tabla_internos').html(templete + body + fin_templete);
        await $('#tabla_internos_cons').DataTable({
            language: {
                url: "./js/es.json"
            }
        });
    });
}

function actualizar(pedido){
    $.get(`back-end/pedidos_internos/pedidos_internos.php?codigo_pedido=${pedido}`, async function (resp) {
        console.log(resp);
        datos_internos();
    });
    
}











