function datos_cosmetica() {
    $.get(`back-end/integra_cosmetica/integra_cosmetica.php?cosmetica=active`, async function (resp) {

        let o = JSON.parse(resp);
        console.log(o);

        let templete = `
        <table id="tabla_cosmetica_cons" class="table table-striped table-bordered" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Estado</th>
                    <th>Recepcion</th>
                    <th>Albaran Proveedor</th>
                    <th>Fecha Recepcion</th>
                    <th>Albaran Transferencia</th>
                    <th>Divicion</th>
                    <th>Numero Referencia</th>
                    <th>Total Unidades</th>
                    <th>Response</th>
                    <th>Fecha Proceso</th>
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
                <td>${element.CODRECEP}</td>
                <td>${element.CODALBPROVE}</td>
                <td>${element.FECRECEP}</td>
                <td>${element.CODALBTRAN}</td>
                <td>${element.CODDIV}</td>
                <td>${element.NRO_REF}</td>
                <td>${element.TOTAL_UND}</td>
                <td>${element.RESPONSE}</td>
                <td>${element.FECHA_PROCESO}</td>
            </tr>`;
        });
        $('#tabla_cosmetica').html(templete + body + fin_templete);
        await $('#tabla_cosmetica_cons').DataTable({
            language: {
                url: "./js/es.json"
            }
        });
    });
}