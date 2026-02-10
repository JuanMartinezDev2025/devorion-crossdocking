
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

function consul_bulto() {

    
    if (bulto != '') {
        
        let bulto = $('#bulto').val();
        
        $.get(`back-end/consul_bulto/consul_bulto.php?bulto=${bulto}`, function (response) {
            console.log(response)
            
            if (response != '[]') {
                $('#deta_bulto').show();

                let o = JSON.parse(response);

                let templete = `
                    <table class="table table-striped table-bordered" id="tabla_pedido" style="font-size: 12px;" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center">Codigo Articulo</th>
                                <th class="text-center">Descripcion Articulo</th>
                                <th class="text-center">EAN</th>
                                <th class="text-center">Lote</th>
                                <th class="text-center">Cantidad Servida</th>
                                <th class="text-center">Cantidad Verificada</th>
                            </tr>
                        </thead>
                    <tbody>`;

                let body = ``;
                let templete_end = `</tbody></table>`;

                o.forEach(element => {
                    body += `
                <tr>
                    <td>${element.codart}</td>
                    <td>${element.desart}</td>
                    <td>${element.ean}</td>
                    <td>${element.lote}</td>
                    <td>${element.cantservida}</td>
                    <td>${element.cantverificada}</td>
                </tr>
                `;
                });

                $('#tabla_pedido').html(templete + body + templete_end);
            }else{
                Toast.fire({
                    icon: 'error',
                    title: 'Por favor diligencie un bulto valido'
                });
            }

        });

        Toast.fire({
            icon: 'success',
            title: 'Consulta Exitosa'
        });

    } else {
        Toast.fire({
            icon: 'error',
            title: 'Por favor diligencie un bulto valido'
        });
    }
}

