//pedidos
function consulta_pedidos(){
    $(document).ready(function(){
        if ( $.fn.dataTable.isDataTable( '#list_pedidos' ) ) {
            table = $('#list_pedidos').DataTable();
            table.destroy();
            dataTablep();
        }else{
            dataTablep();
        }
    })
}
function dataTablep(){
    let pedidos = 'ALL';
    body = ``;
    $.ajax({
        url: 'back-end/monitores.php',
        type: 'GET',
        data: {pedidos},
        success: async function(response){
            let o = JSON.parse(response);
            console.log(o);
            let body = ``;
           
            o.forEach(element=>{
                body += `
                    <tr>
                        <td>${element.pedido}</td>
                        <td>${element.articulo}</td>
                        <td>${element.lote}</td>
                        <td>${element.unidad}</td>
                        <td>${element.cant}</td>
                        <td>${element.fecha_d}</td>
                        <td>${element.hora_d}</td>
                        <td>${element.fecha_t}</td>
                        <td>${element.hora_t}</td>
                        <td>${element.msg}</td>
                        <td>${element.bloq}</td>
                        <td>${element.areas}</td>
                        <td>${element.codmov}</td>
                        <td>${element.btn}</td>
                    </tr>
                `;
            });
            // console.log(body);
             $('#lineas').html(body);
             $('#list_pedidos').dataTable();
            // $('#list_pedidos').dataTable( {
            //     retrieve: true,
            //     data : o,
            //     order: [[5, 'asc']],
            //     columns: [
            //         {"data" : "pedido"}, 
            //         {"data" : "articulo"},
            //         {"data" : "lote"},
            //         {"data" : "unidad"},
            //         {"data" : "cant"},
            //         {"data" : "fecha_d"},
            //         {"data" : "hora_d"},
            //         {"data" : "fecha_t"},
            //         {"data" : "hora_t"},
            //         {"data" : "msg"},
            //         {"data" : "bloq"},
            //         {"data" : "areas"},
            //         {"data" : "codmov"},
            //         {"data" : "btn"},
            //     ]
            // });
        
        }
    })
}

function reintentar_ped(pedido){
    console.log(pedido);
    let template='';
    if(confirm('Seguro que desea reintentar el registro?')){
        let codped = pedido;
        $.ajax({
            url: 'back-end/monitores.php',
            type: 'GET',
            data: {codped},
            success: function(response){
                console.log(response);
                template +=`
                <div class="alert alert-success" role="alert" id="alerta_pro">
                    <strong>Exito!</strong> El pedido se reintento
                </div>`;
                $('#resultp').html(template);
                setTimeout(function(){ $('#alerta_pro').alert('close'); }, 2000);
                consulta_pedidos();
            }
        })
    }
}


//Recepcion
function consulta_recepcion(){
    $(document).ready(function(){
        if ( $.fn.dataTable.isDataTable( '#list_recepciones' ) ) {
            table = $('#list_recepciones').DataTable();
            table.destroy();
            dataTabler();
        }else{
            dataTabler();
        }
    })
}
function dataTabler(){
    let recepcion = 'ALL';
    $.ajax({
        url: 'back-end/monitores.php',
        type: 'GET',
        data: {recepcion},
        success: function(response){
            let o = JSON.parse(response);
            console.log(o);
            $('#list_recepciones').dataTable( {
                retrieve: true,
                data : o,
                //order: [[5, 'asc']],
                columns: [
                    {"data" : "recepcion"}, 
                    {"data" : "cod_orec"},
                    {"data" : "tipo"},
                    {"data" : "albprove"},
                    {"data" : "seclin"},
                    {"data" : "articulo"},
                    {"data" : "unidad"},
                    {"data" : "cantidad"},
                    {"data" : "lote"},
                    {"data" : "msg"},
                    {"data" : "btn"}
                ]
            });
        
        }
    })
}

function reintentar_rec(recepcion){
    console.log(recepcion);
    let template='';
    if(confirm('Seguro que desea reintentar el registro?')){
        let codrec = recepcion;
        $.ajax({
            url: 'back-end/monitores.php',
            type: 'GET',
            data: {codrec},
            success: function(response){
                console.log(response);
                template +=`
                <div class="alert alert-success" role="alert" id="alerta_pro">
                    <strong>Exito!</strong> La recepcion se reintento
                </div>`;
                $('#resultp').html(template);
                setTimeout(function(){ $('#alerta_pro').alert('close'); }, 2000);
                consulta_recepcion();
            }
        })
    }
}

//Movimientos
function consulta_movimiento(){
    $(document).ready(function(){
        if ( $.fn.dataTable.isDataTable( '#list_movimientos' ) ) {
            table = $('#list_movimientos').DataTable();
            table.destroy();
            dataTablem();
        }else{
            dataTablem();
        }
    })
}
function dataTablem(){
    let movimiento = $("#selecttipo").val();
    $.ajax({
        url: 'back-end/monitores.php',
        type: 'GET',
        data: {movimiento},
        success: function(response){
            let o = JSON.parse(response);
            //console.log(o);
            $('#list_movimientos').dataTable( {
                retrieve: true,
                data : o,
                order: [[10, 'asc']],
                columns: [
                    {"data" : "codmov"}, 
                    {"data" : "dirmov"},
                    {"data" : "tipo"},
                    {"data" : "areaorigen"},
                    {"data" : "areadestino"},
                    {"data" : "concepto"},
                    {"data" : "articulo"},
                    {"data" : "unidad"},
                    {"data" : "cantidad"},
                    {"data" : "lote"},
                    {"data" : "fecha"},
                    {"data" : "msg"},
                    {"data" : "btn"}
                ]
            });
        
        }
    })
}

function reintentar_mov(movimiento){
    console.log(movimiento);
    let template='';
    if(confirm('Seguro que desea reintentar el registro?')){
        let codmov = movimiento;
        $.ajax({
            url: 'back-end/monitores.php',
            type: 'GET',
            data: {codmov},
            success: function(response){
                console.log(response);
                template +=`
                <div class="alert alert-success" role="alert" id="alerta_pro">
                    <strong>Exito!</strong> El movimiento se reintento
                </div>`;
                $('#resultp').html(template);
                setTimeout(function(){ $('#alerta_pro').alert('close'); }, 2000);
                consulta_recepcion();
            }
        })
    }
}

//Devoluciones
function consulta_devolucion(){
    $(document).ready(function(){
        if ( $.fn.dataTable.isDataTable( '#list_devoluciones' ) ) {
            table = $('#list_devoluciones').DataTable();
            table.destroy();
            dataTabled();
        }else{
            dataTabled();
        }
    })
}
function dataTabled(){
    let devoluciones = 'ALL';
    $.ajax({
        url: 'back-end/monitores.php',
        type: 'GET',
        data: {devoluciones},
        success: function(response){
            let o = JSON.parse(response);
            console.log(o);
            $('#list_devoluciones').dataTable( {
                retrieve: true,
                data : o,
                //order: [[5, 'asc']],
                columns: [
                    {"data" : "recepcion"}, 
                    {"data" : "cod_orec"},
                    {"data" : "tipo"},
                    {"data" : "albprove"},
                    {"data" : "seclin"},
                    {"data" : "articulo"},
                    {"data" : "unidad"},
                    {"data" : "cantidad"},
                    {"data" : "lote"},
                    {"data" : "msg"},
                    {"data" : "btn"}
                ]
            });
        
        }
    })
}

function reintentar_dev(cod_dev){
    console.log(cod_dev);
    let template='';
    if(confirm('Seguro que desea reintentar el registro?')){
        let coddev = cod_dev;
        $.ajax({
            url: 'back-end/monitores.php',
            type: 'GET',
            data: {coddev},
            success: function(response){
                console.log(response);
                template +=`
                <div class="alert alert-success" role="alert" id="alerta_pro">
                    <strong>Exito!</strong> La devolución se reintento
                </div>`;
                $('#resultp').html(template);
                consulta_devolucion();
                setTimeout(function(){ $('#alerta_pro').alert('close'); }, 2000);
                
            }
        })
    }
}



//Stock
function consulta_stock(){
    $(document).ready(function(){
        if ( $.fn.dataTable.isDataTable( '#list_recepciones' ) ) {
            table = $('#list_recepciones').DataTable();
            table.destroy();
            dataTablestk();
        }else{
            dataTablestk();
        }
    })
}
function dataTablestk(){
    let stock = 'ALL';
    $.ajax({
        url: 'back-end/monitores.php',
        type: 'GET',
        data: {stock},
        success: function(response){
            let o = JSON.parse(response);
            console.log(o);
            $('#list_recepciones').dataTable( {
                retrieve: true,
                data : o,
                //order: [[5, 'asc']],
                columns: [
                    {"data" : "codigo"}, 
                    {"data" : "nombre"},
                    {"data" : "lote"},
                    {"data" : "bodega"},
                    {"data" : "canp"},
                    {"data" : "cani"}
                ]
            });
        
        }
    })
}