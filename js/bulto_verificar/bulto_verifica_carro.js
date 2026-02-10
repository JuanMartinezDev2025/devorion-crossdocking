function verifica_estado(){
    let s_codrecurso = $("#codrecurso").val();
    $.ajax({
        url: 'back-end/bulto_verificar/bulto_carro.php',
        type: 'GET',
        data: {s_codrecurso},
        success: function (response) {
            let data = JSON.parse(response);
            console.log(data.estado)
            document.getElementById("url1").href = data.url1;
            document.getElementById("url2").href = data.url2;
            if(data.estado == '0'){
                document.getElementById("tabla_inf").style.display = "none";
                document.getElementById("tabla_fin").style.display = "none";
                document.getElementById("filtro").style.display = "block";
            }
            if(data.estado == '1'){
                document.getElementById("tabla_inf").style.display = "none";
                document.getElementById("tabla_fin").style.display = "block";
                document.getElementById("filtro").style.display = "none";
            }
            
        }
    })
}


function validar() {
    let bulto = $("#bulto").val(), codrecurso = $("#codrecurso").val(), template = '';
    $.ajax({
        url: 'back-end/bulto_verificar/bulto_carro.php',
        type: 'GET',
        data: { bulto, codrecurso},
        success: function (response) {
            console.log(response)
            if (response === '0') {
                console.log('bn')
                $("#cb_title").html(codrecurso);
                lineas(codrecurso)
                document.getElementById("bulto").focus();
            } 
            if(response == 1) {
                template += `
                <div class="alert alert-warning" role="alert" id="alerta_add">
                    <strong>Notificacion!</strong> en la lectura, el bulto ya se encuentra registrado sin cargar.
                </div>`;
                $('#reporte_error').html(template);
                $('#modal_alerta').modal("show");
                setTimeout(function () { $("#modal_alerta").modal("hide"); document.getElementById("bulto").focus(); }, 3000);
                $("#cb_title").html(codrecurso);
                lineas(codrecurso)
            }
            if(response == 2) {
                template += `
                <div class="alert alert-danger" role="alert" id="alerta_add">
                    <strong>Error!</strong> en la lectura del bulto o estado diferente a 2000, por favor verifique el codigo.
                </div>`;
                $('#reporte_error').html(template);
                $('#modal_alerta').modal("show");
                setTimeout(function () { $("#modal_alerta").modal("hide"); document.getElementById("bulto").focus();}, 3000);
            }
            if(response == 3) {
                template += `
                <div class="alert alert-danger" role="alert" id="alerta_add">
                    <strong>Error!</strong> en la lectura, el bulto ya se encuentra registrado y cargado.
                </div>`;
                $('#reporte_error').html(template);
                $('#modal_alerta').modal("show");
                setTimeout(function () { $("#modal_alerta").modal("hide"); document.getElementById("bulto").focus(); }, 3000);
            }
            if(response == 4) {
                template += `
                <div class="alert alert-danger" role="alert" id="alerta_add">
                    <strong>Error!</strong> en la lectura, el ya alcanzo el limite de bultos permitidos.
                </div>`;
                $('#reporte_error').html(template);
                $('#modal_alerta').modal("show");
                setTimeout(function () { $("#modal_alerta").modal("hide"); document.getElementById("bulto").focus(); }, 3000);
            }
            $("#bulto").val('')
            
        }
    })
}

function modal_alerta_reporte(){
    let bulto = $("#bulto").val();
    $.ajax({
        url: 'back-end/bulto_verificar/bulto.php',
        type: 'GET',
        data: { bulto },
        success: function (response) {
            console.log(response)
            if (response == 1) {
                lineas();
            } else {
                let reporte_error = document.getElementById('reporte_error');
                reporte_error.innerHTML = 'Estado diferente a 9000, por favor verifique el codigo.';
                $('#modal_alerta').modal("show");
            }
        }
    });
}

function lineas(recurso) {
    let cod_recurso = recurso;
    $.ajax({
        url: 'back-end/bulto_verificar/bulto_carro.php',
        type: 'GET',
        data: { cod_recurso },
        success: function (response) {
            document.getElementById("tabla_inf").style.display = "block";
            let datas = JSON.parse(response);
            //console.log(datas);
            let template = '';
            datas.forEach(data => {
                template += `
                <tr>
                    <td>${data.seq}</td>
                    <td>${data.bulto}</td>
                    <td>${data.pedido}</td>
                    <td>${data.serie}</td>
                    <td>${data.nromov}</td>
                </tr>`

            });
            $('#lineas').html(template);
        }
    })
}

function lectura() {
    let bulto_lect = $("#bulto").val(), ean = $("#ean").val(), template = '';
    const postData = {
        bulto: bulto_lect,
        ean: ean
    };

    $.post('back-end/bulto_verificar/bulto.php', postData, function (response) {
        console.log(response);
        if (response === '0') {
            
            let reporte_error = document.getElementById('reporte_error');
            reporte_error.innerHTML = 'el ean no esta relacionado a ningun articulo del bulto o la linea ya esta completa.';
            $('#modal_alerta').modal("show");
            $("#ean").val('');
            document.getElementById("ean").focus();
            
            // template += `
            // <div class="alert alert-danger" role="alert" id="alerta_erro">
            //     <strong>Error!</strong> el ean no esta relacionado a ningun articulo del bulto o la linea ya esta completa.
            // </div>`;
            // $('#result1').html(template);
            // setTimeout(function () { $('#alerta_erro').alert('close'); }, 3000);
        }
        if (response === '1') {
            $("#ean").val('');
            lineas();
        }
        if (response.substr(0, 1) == 'L') {
            $("#lote_lee").html(response.substr(1));
            $("#confirma_lote").modal("show");
            $("#ean").val('');
            lineas();
            activa_f();
        }
    });

}
function activa_f() {
    document.addEventListener("keyup", function (event) {
        if (event.code === 'Enter') {
            cerrar_modal();
        }
    });
}

function cerrar_modal() {
    $("#confirma_lote").modal("hide");
    document.getElementById("ean").focus();
}

function confirmar() {
    let bulto_conf = $("#bulto").val(), template = '';
    $.ajax({
        url: 'back-end/bulto_verificar/bulto.php',
        type: 'GET',
        data: { bulto_conf },
        success: function (response) {
            if (response == 1) {
                template += `
                <div class="alert alert-success" role="alert" id="alerta_erro">
                    <strong>Exito!</strong> Bulto finalizado correctamente.
                </div>`;
                $('#result1').html(template);
                setTimeout(function () {
                    $('#alerta_erro').alert('close');
                    // location.href ='https://orion.systemsolutions.com.co/main.php?verificar_bulto';}, 4000);
                    location.href = 'https://orion.logitrack.com.co/main.php?verficar_bulto';
                }, 4000);
            } else {
                let reporte_error = document.getElementById('reporte_error');
                reporte_error.innerHTML = 'hay lineas con diferencias, por favor validar';
                $('#modal_alerta').modal("show");
                $("#ean").val('');
                
                // template += `
                // <div class="alert alert-danger" role="alert" id="alerta_erro">
                //     <strong>Error!</strong> hay lineas con diferencias, por favor validar.
                // </div>`;
                // $('#result1').html(template);
                // setTimeout(function () { $('#alerta_erro').alert('close'); }, 3000);
            }
        }
    })
}