
let RutaCliente;
let listaExcel = [];
let valorParametro = null;  // Variable para almacenar el valor del parámetro

function consulta_cliente(id) {
    console.log(`Consultando cliente con ID: ${id}`);
    $.ajax({
        url: 'back-end/verificador/clientes.php',
        type: 'GET',
        data: { consulta: 1, cod_cliente: id },
        success: function (response) {
            if (response?.trim()) {
                $("#cliente").val(response);
                valorParametro = response;
                console.log(`Cliente con ID: ${id} seleccionado.`);
            } else {
                console.error("La respuesta está vacía o no es válida.");
            }
            actualizar_selector();
        },
        error: () => console.error("Error en la consulta del cliente.")
    });
}

function call_selects(permisos, usuario) {
    $.ajax({
        url: 'back-end/verificador/clientes.php',
        type: 'GET',
        data: { clientes: true },
        success: function (response) {
            const select = $("#cliente");
            try {
                const datos = JSON.parse(response);
                select.html('<option value="">Seleccione un cliente...</option>');
                datos.forEach(({ id, cliente }) => {
                    select.append(new Option(cliente, id));
                    if (permisos === 'Cliente' && usuario === cliente) {
                        select.val(id).prop('disabled', true);
                        select.css("background-color", "red");

                    }
                });
            } catch (e) {
                console.error("Error al parsear los clientes:", e);
            }
            setTimeout(() => {
                if (!valorParametro && !select.val()) {
                    select.val('9');
                    console.log('Valor predeterminado (9) asignado.');
                }
                actualizar_selector();
            }, 1200);
        },
        error: () => console.error("Error al cargar los clientes.")

    });
}

function actualizar_selector() {
    const selector = $("#cliente");
    const enMain = window.location.href.includes("devorion/main.php");
    selector.css('pointer-events', enMain || !selector.val() ? 'auto' : 'none');
}

/* function actualizar_input() {
    const input = $("input.form-control[type='text']"); // Corregido: Definir la constante 'input'
    const enMain = window.location.href.includes("devorion/main.php");
    input.css('pointer-events', enMain || !input.val() ? 'auto' : 'none');
}

function call_selects() {
    let divisiones = true;
    $.ajax({
        url: 'back-end/verificador/clientes.php',
        type: 'GET',
        data: { divisiones },
        success: function (response) {
            let select_cliente = document.getElementById('select-cliente');
            let datos = JSON.parse(response);
            datos.map(index => {
                var opt = document.createElement('option');
                opt.value = index.CODDIV;
                opt.innerHTML = index.DESDIV;
                cliente.appendChild(opt);
				actualizar_input();
            });
        }
    })
} */
//-----------
var selectedFile='';
document.getElementById("fileUpload").addEventListener("change", function(event) {
    selectedFile = event.target.files[0];
    //console.log(selectedFile)
});

function cargar_datos(){
    let cli = $("#cliente").val(), bod = $("#bodega").val(), error='';
    if(cli === ''){error+='- Falta Seleccionar Cliente<br>';}
    if(bod === ''){error+='- Falta Seleccionar Bodega<br>';}
    if(selectedFile === ''){error+='- Falta Seleccionar archivo<br>';}
    
    let template='';
    if(error !== ''){
        template +=`
        <div class="alert alert-danger" role="alert" id="alerta_add">
            <strong><i class="fas fa-times"></i> Error!</strong> Faltan los sigueinte datos:<br>${error}
        </div>`;
        $('#result').html(template);
        setTimeout(function(){ $('#alerta_add').alert('close'); }, 3000);
    }else{
        $('#verf').trigger('reset');
        document.getElementById("datos_tabla").style.display = "block";
            
        if (selectedFile) {
            var fileReader = new FileReader();
            fileReader.onload = function(event) {
                var data = event.target.result;
                var workbook = XLSX.read(data, {
                    type: "binary"
                });
                workbook.SheetNames.forEach(sheet => {
                    let rowObject = XLSX.utils.sheet_to_row_object_array(
                        workbook.Sheets[sheet]
                    );
                    let jsonObject = JSON.stringify(rowObject);
                    let vartel='', lin=1, datalineas='', nrerror=0;
                    rowObject.forEach(data =>{
                        let var1='', var2='', var3='', var4='', var5='', var6='', varvaseg, pobla='', errorp='', codp='', selin='', cadu='';
                      if (typeof data['CODALBTRAN'] === 'undefined' || data['CODALBTRAN']==='') {var1 = '';}else{var1=data['CODALBTRAN'];}
                      if (typeof data['DESTRAN'] === 'undefined') {var2 = '';}else{var2=data['DESTRAN'];}
                      if (typeof data['CODPROVE'] === 'undefined') {var3 = '';}else{var3=data['CODPROVE'];}
                      if (typeof data['INFOCLIEXTRA'] === 'undefined') {var4 = '';}else{var4=data['INFOCLIEXTRA'];}
                      if (typeof data['OBSERVACIONES'] === 'undefined') {var5 = '';}else{var5=data['OBSERVACIONES'];}
                      if (typeof data['CODALBPROVE'] === 'undefined' || data['CODALBPROVE']==='') {codp= data['CODORDREC'];}else{codp=data['CODALBPROVE'];}
                      if (typeof data['SECLINREC'] === 'undefined' || data['SECLINREC']==='') {selin= lin;}else{selin=data['SECLINREC'];}
                      if (typeof data['CADUCI'] === 'undefined' || data['CADUCI']==='') {cadu= '';}else{cadu=data['CADUCI'];}
                      if (typeof data['CODORDREC'] === 'undefined') {var6 = ''; errorp+='Error'}else{var6=data['CODORDREC'];}
                        datalineas += `
                        <input type="hidden" id="clientev" value="${cli}"> <input type="hidden" id="bodegav" value="${bod}">
                        <tr>
                            <td>${lin}<input type="hidden" name="linrec[]" value="${lin}"></td>
                            <td>${var6}<input type="hidden" name="codorec[]" value="${var6}"></td>
                            <td>${data['TIPORDREC']}<input type="hidden" name="tipo[]" value="${data['TIPORDREC']}"></td>
                            <td>${var1}<input type="hidden" name="codalbt[]" value="${var1}"></td>
                            <td>${var2}<input type="hidden" name="dest[]" value="${var2}"></td>
                            <td>${var3}<input type="hidden" name="codp[]" value="${var3}"></td>
                            <td>${codp}<input type="hidden" name="codalbpr[]" value="${codp}"></td>
                            <td>${data['FECRECEP']}<input type="hidden" name="fecha[]" value="${data['FECRECEP']}"></td>
                            <td>${data['HORARECEP']}<input type="hidden" name="hora[]" value="${data['HORARECEP']}"></td>
                            <td>${var4}<input type="hidden" name="infoext[]" value="${var4}"></td>
                            <td>${selin}<input type="hidden" name="seqlin[]" value="${selin}"></td>
                            <td>${data['CODART']}<input type="hidden" name="codart[]" value="${data['CODART']}"></td>
                            <td>${data['DESART']}<input type="hidden" name="desart[]" value="${data['DESART']}"></td>
                            <td>${data['CANTIDAD']}<input type="hidden" name="cantidad[]" value="${data['CANTIDAD']}"></td>
                            <td>${data['CODLOT']}<input type="hidden" name="codlot[]" value="${data['CODLOT']}"></td>
                            <td>${cadu}<input type="hidden" name="caduci[]" value="${cadu}"></td>
                            <td>${var5}<input type="hidden" name="infoextl[]" value="${var4}"></td>
                            <td>${errorp}</td>
                        </tr>`;
                        lin++;
                        if(errorp !== ''){nrerror++}
                        $('#lineas').html(datalineas);
                    });
                    if(nrerror===0){document.getElementById("btn_env").style.display = "block";}
                });
            };
            fileReader.readAsBinaryString(selectedFile);
        }
        
    }

}


function enviar_datos(){
    document.getElementById("carga").style.display = "block";
    let cliente = $("#clientev").val(), bodega = $("#bodegav").val();
    let linrec = document.getElementsByName("linrec[]"), alinrec = [];
    let cod = document.getElementsByName("codorec[]"), acodorec = [];
    let tipo = document.getElementsByName("tipo[]"), atipo = [];
    let codalbt = document.getElementsByName("codalbt[]"), acodalbt = [];
    let dest = document.getElementsByName("dest[]"), adest = [];
    let codp = document.getElementsByName("codp[]"), acodp = [];
    let codalbpr = document.getElementsByName("codalbpr[]"), acodalbpr = [];
    let fecha = document.getElementsByName("fecha[]"), afecha = [];
    let hora = document.getElementsByName("hora[]"), ahora = [];
    let infoext = document.getElementsByName("infoext[]"), ainfoext = [];
    let seqlin = document.getElementsByName("seqlin[]"), aseqlin = [];
    let codart = document.getElementsByName("codart[]"), acodart = [];
    let desart = document.getElementsByName("desart[]"), adesart = [];
    let cantidad = document.getElementsByName("cantidad[]"), acantidad = [];
    let codlot = document.getElementsByName("codlot[]"), acodlot = [];
    let caduci = document.getElementsByName("caduci[]"), acaduci = [];
    let infoextl = document.getElementsByName("infoextl[]"), ainfoextl = [];
    for (let i = 0; i < cod.length; i++) {
        acodorec.push(cod[i].value);
        alinrec.push(linrec[i].value);
        atipo.push(tipo[i].value);
        acodalbt.push(codalbt[i].value);
        adest.push(dest[i].value);
        acodp.push(codp[i].value);
        acodalbpr.push(codalbpr[i].value);
        afecha.push(fecha[i].value);
        ahora.push(hora[i].value);
        ainfoext.push(infoext[i].value);
        aseqlin.push(seqlin[i].value);
        acodart.push(codart[i].value);
        adesart.push(desart[i].value);
        acantidad.push(cantidad[i].value);
        acodlot.push(codlot[i].value);
        acaduci.push(caduci[i].value);
        ainfoextl.push(infoextl[i].value);
    }
    $.ajax({
        url: 'back-end/verificador/clientes.php',
        type: 'POST',
        data: { cliente,bodega, acodorec, alinrec, atipo, acodalbt, adest, acodp, acodalbpr, afecha, ahora, ainfoext, aseqlin, acodart, adesart, acantidad, acodlot, acaduci, ainfoextl},
        success: function(response) {
            console.log('Respuesta del servidor:', response);
            document.getElementById("carga").style.display = "none";
            document.getElementById("datos_tabla").style.display = "none";
            document.getElementById("btn_env").style.display = "none";
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.log('Error:', textStatus, errorThrown);
        }
    });
}

