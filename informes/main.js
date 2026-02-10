
$(document).ready(function () {
    setInterval(consul_data, 600);
});

function consul_data() {

    $.get(``, function (response) {
        
    });

    $.get(`bk-main.php?consul_data=all`, function (response) {
        console.log(response)

        // ------------------------------------------------------------------------------------

        let o = JSON.parse(response);
        let item_estados = o[0].cabecera[0];

        let templete = `
            <table class="table table-striped table-bordered" cellspacing="0" style="text-align: center;">
                <tr>
                    <th colspan="7">Resumen General</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Error</th>
                    <th style="font-size: 13px;">${item_estados.error}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Estado</th>
                    <th style="font-size: 13px;">Nro</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Pdt. Lanzar</th>
                    <th style="font-size: 13px;">${item_estados.pdt_lanzar}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Preparacion</th>
                    <th style="font-size: 13px;">${item_estados.en_curso}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Finalizados</th>
                    <th style="font-size: 13px;">${item_estados.finalizados}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Expedidos</th>
                    <th style="font-size: 13px;">${item_estados.expedidos}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Anulados</th>
                    <th style="font-size: 13px;">${item_estados.anulados}</th>
                </tr>
                <tr>
                    <th style="font-size: 13px;">Total</th>
                    <th style="font-size: 13px;">${parseInt(item_estados.error) + parseInt(item_estados.pdt_lanzar) + parseInt(item_estados.en_curso) + parseInt(item_estados.finalizados) + parseInt(item_estados.expedidos) + parseInt(item_estados.anulados)}</th>
                </tr>
            </table>`;

        $('#container_estados').html(templete);

        // ------------------------------------------------------------------------------------

        let body = ``;
        let templete_end = ``;

        templete = `
            <table class="table table-striped table-bordered" cellspacing="0" style="text-align: center;">
                <thead>
                    <tr>
                        <th style="font-size: 13px;" colspan="8">RESUMEN POR CLIENTE</th>
                    </tr>
                    <tr>
                        <th style="font-size: 13px;">Cliente</th>
                        <th style="font-size: 13px;">Total</th>
                        <th style="font-size: 13px;">Error</th>
                        <th style="font-size: 13px;">Pdt. Lanzar</th>
                        <th style="font-size: 13px;">En Curso</th>
                        <th style="font-size: 13px;">Finalizados</th>
                        <th style="font-size: 13px;">Anulados</th>
                        <th style="font-size: 13px;">Cajas/Und</th>
                    </tr>
                </thead>
                <body>`;

        body = ``;
        templete_end = `</body></table>`;

        item_lineas = o[0].lineas;

        o[0].lineas.forEach(element => {

            body += `
                <tr>
                    <th style="font-size: 13px;">${element.cliente}</th>
                    <th style="font-size: 13px;">${element.total}</th>
                    <th style="font-size: 13px;">${element.error}</th>
                    <th style="font-size: 13px;">${element.pdt_lanzar}</th>
                    <th style="font-size: 13px;">${element.en_curso}</th>
                    <th style="font-size: 13px;">${element.finalizados}</th>
                    <th style="font-size: 13px;">${element.anulados}</th>
                    <th style="font-size: 13px;">${element.num_cajas}</th>
                </tr>`;
        });

        $('#container_lineas').html(templete + body + templete_end);

        // ------------------------------------------------------------------------------------

    });
}