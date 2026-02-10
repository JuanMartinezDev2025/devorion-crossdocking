function consul_report_bulto(){
    
    let bulto = $('#bultocode').val();
        
    $.get(`back-end/reporte_error/reporte_error.php?bulto=${bulto}`, async function(response){
        
        let o = JSON.parse(response);
        
        let body = ``;
        
        let templete = `<table class="table table-striped table-bordered" id="report_error">
                            <thead>
                               <tr>
                                  <th>Usuario</th>
                                  <th>Bulto</th>
                                  <th>Error</th>
                                  <th>Fecha</th>
                               </tr>
                            </thead>
                            <tbody>`;
        
        let templete_end = `</tbody></table>`;
        
        o.forEach(data=>{
            body += `
                <tr>
                    <td>${data.usuario}</td>
                    <td>${data.bulto}</td>
                    <td>${data.error}</td>
                    <td>${data.fecha}</td>
                </tr>
            `;
        })
        
        await $('#tabla_report_error').html(templete+body+templete_end);
        
        await $('#report_error').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'csv', 'excel'
            ]
        });
    });
}