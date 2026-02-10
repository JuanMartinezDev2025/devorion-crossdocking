let RutaCliente;
let listaExcel = [];
var ciudad = '';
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

async function procesarDatosSwitch(datos) {
    console.log(datos)
    let pobla = '',
        datanif = '',
        codArt = '',
        telefDest = '',
        valorAseg = '',
        errorp = '';

    const sendData = document.getElementById('sendData');

    // Verifica la ciudad en la base de datos

    try {
        let poblacion = await valida_poblacion(datos.ciudad);

        if (poblacion == 0) {
            pobla = datos.ciudad;
            errorp += 'Error. Ciudad no tiene danne <br>';
            sendData.style.backgroundColor = "red";
            sendData.disabled = true

        } else {
            pobla = poblacion;
        }
    } catch (error) {
        pobla = datos.ciudad;
        errorp += 'Error al validar la poblacion <br>';
        console.log('Error al verificar la poblacion:', error);
        sendData.style.backgroundColor = "red";
        sendData.disabled = true
    }

    // Verifica el nif en la base de datos

    try {
        let NIF = await valida_nif(datos.nif);


        if (NIF == '0') {
            datanif = datos.nif;
            errorp += 'Error. Nif no existe<br>';
            console.log(datanif);
            sendData.style.backgroundColor = "red";
            sendData.disabled = true
        } else {
            datanif = NIF;
        }
    } catch (error) {
        datanif = datos.nif;
        errorp += 'Error al validar el nif <br>';
        console.log('Error al verificar la poblacion:', error);
    }

    // Verifica el codigo articulo en la base de datos
    try {
        let codigoArticulo = await valida_codArt(datos.codArt);
        console.log("Este es el numero de la validacion:"+datos.codArt+"y este es el resultado"+codigoArticulo);
        if (codigoArticulo == '0') {
            codArt = datos.codArt;
            errorp += 'Error. Codigo articulo no existe <br>   ';
            sendData.style.backgroundColor = "red";
            sendData.disabled = true

        } else {
           codArt = codigoArticulo;
        }
    }  catch (error) {
        codArt = datos.cod_art;
        errorp += 'Error al validar el codigo de articulo  ';
        console.log('Error al verificar la poblacion:', error);
    }

    // Verifica si el codigo es undefined
    let codigoArticulo = datos.codArt;

    if (typeof codigoArticulo === 'undefined') {
        codArt = ' - '
    } else {
        codArt = datos.codArt;
    }

    // Verifica si el nif es undefined
    let NIF = datos.nif;

    if (typeof NIF === 'undefined') {
        datanif = ' - '
    } else {
        datanif = datos.nif;
    }


    // Verifica si el telefono es undefined
    let telefonoDestinatario = datos.tel_dest;

    if (typeof telefonoDestinatario === 'undefined') {
        telefDest = '  '
    } else {
        telefDest = datos.tel_dest;
    }


    // Verifica si el valor asegurado es undefined
    let valorAsegurado = datos.val_aseg;

    if (typeof valorAsegurado === 'undefined') {
        valorAseg = ' 0 '
    } else {
        valorAseg = datos.val_aseg;
    }

    // Devuelve los datos
    return {
        pobla, datanif, codArt, telefDest, valorAseg, errorp
    };
}

//-----------
var selectedFile = '';
document.getElementById("fileUpload").addEventListener("change", function (event) {
    selectedFile = event.target.files[0];

    console.log(selectedFile)
});

function cargar_datos() {
    let cli = $("#cliente").val(), bod = $("#bodega").val(), error = '';
    if (cli === '') { error += '- Falta Seleccionar Cliente<br>'; }
    if (bod === '') { error += '- Falta Seleccionar Bodega<br>'; }
    if (selectedFile === '') { error += '- Falta Seleccionar archivo<br>'; }


    let template = '';
    if (error !== '') {
        template += `
        <div class="alert alert-danger" role="alert" id="alerta_add">
            <strong><i class="fas fa-times"></i> Error!</strong> Faltan los sigueinte datos:<br>${error}
        </div>`;
        $('#result').html(template);
        setTimeout(function () { $('#alerta_add').alert('close'); }, 3000);
    } else {
        document.getElementById("datos_tabla").style.display = "block";
        //Pasar la fecha
        var fecha = new Date(); //Fecha actual
        var mes = fecha.getMonth() + 1; //obteniendo mes
        var dia = fecha.getDate(); //obteniendo dia
        var ano = fecha.getFullYear(); //obteniendo a単o
        if (dia < 10)
            dia = '0' + dia; //agrega cero si el menor de 10
        if (mes < 10)
            mes = '0' + mes //agrega cero si el menor de 10

        if (selectedFile) {
            var fileReader = new FileReader();
            fileReader.onload = function (event) {
                var data = event.target.result;
                var workbook = XLSX.read(data, {
                    type: "binary"
                });

                // XLSX.writeFile(workbook, "Plantilla.xlsx",{
                //     bookType: "xlsx",
                //     type: "binary"
                // });

                workbook.SheetNames.forEach(sheet => {
                    let rowObject = XLSX.utils.sheet_to_row_object_array(
                        workbook.Sheets[sheet]
                    );
                    let jsonObject = JSON.stringify(rowObject);
                    console.log(jsonObject)
                    let vartel = '', lin = 1, datalineas = '';
                    rowObject.forEach(async data => {

                        let ciudadDest,
                            nif,
                            cod_art
                        console.log(cli);


                        switch (cli) {
                            case '1':
                                console.log(cli);
                                break;

                            // SEVEN PHARMA COLOMBIA S.A.S

                            case '2':
                                console.log(cli);

                                ciudadDest = data['Ciudad'];
                               // nif = data['Número de identificación fiscal'];--<td>${datosSeven.datanif}</td>

                               nif ="900569874-8";
                               cod_art = data['Número de artículo'];
                                telDest = data['Teléfono 1'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosSeven = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                        <tr>
                            <td>${lin}</td>
                            <td>${nif}</td>
                            <td>${data['Nombre de la sociedad']}</td>
                            <td>${data['Número de documento']}</td>
                            <td>${data['Número de referencia de deudor/acreedor']}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${data['Código de cliente/proveedor']}</td>
                            <td>${data['Número de identificación fiscal_1']}</td>
                            <td>${data['Nombre de cliente/proveedor']}</td>
                            <td>${data['Calle']}</td>
                            <td>${datosSeven.telefDest}</td>
                            <td>${datosSeven.pobla}</td>
                            <td>${datosSeven.valorAseg}</td>
                            <td>${data['Número de artículo']}</td>
                            <td>${data['Descripción artículo/serv.']}</td>
                            <td>${data['CANTIDAD']}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>${datosSeven.errorp}</td>
                        </tr>`;
                                break;
                            // 
                            case '3':
                                console.log(cli);
                                break;


                            // PUIG COLOMBIA SAS
                            case '4':
                                console.log(cli);
                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['0'];

                                console.log(ciudadDest);

                                const datosPuig = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                         <tr>
                             <td>${lin}</td>
                             <td>${datosPuig.datanif}</td>
                             <td>${data['NOMBRE']}</td>
                             <td>${data['NRO_PEDIDO_CTE']}</td>
                             <td>${data['NRO_DOCUMENTO_PEDIDO']}</td> 
                             <td>${dia + '-' + mes + '-' + ano}</td>
                             <td>${dia + '-' + mes + '-' + ano}</td>
                             <td>${data['CODIGO_CLIENTE']}</td>
                             <td>${data['NIT_DESTINATARIO']}</td>
                             <td>${data['NOMBRE_DESTINATARIO']}</td>
                             <td>${data['DIRECCION_DESTINATARIO']}</td>
                             <td>${datosPuig.telefDest}</td>
                             <td>${datosPuig.pobla}</td>
                             <td>${datosPuig.valorAseg}</td>
                             <td>${datosPuig.codArt}</td>
                             <td>${data['DESCRIPCION_ARTICULO']}</td>
                             <td>${data['CANTIDAD']}</td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td>${datosPuig.errorp}</td>
                         </tr>`;
                                break;

                            // AXON PHARMA COLOMBIA S.A.S //    
                            case '5':
                                console.log(cli);

                                ciudadDest = data['NomCiud'];
                                nif = "900078437-5"; 
                                nombre = "AXON PHARMA COLOMBIA S.A.S."; 
                                cod_art = data['Cod'];
                                telDest = data['0'];
                                valAseg = data['0'];

                                console.log(ciudadDest);

                                const datosAxion = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                        <tr>
                            <td>${lin}</td>
                            <td>${datosAxion.datanif}</td>
                            <td>${nombre}</td>
                            <td>${data['Factura']}</td>
                            <td>${data['Factura']}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${data['Cliente']}</td>
                            <td>${data['Cliente']}</td>
                            <td>${data['Nombre cliente']}</td>
                            <td>${data['DirDesp']}</td>
                            <td>${datosAxion.telefDest}</td>
                            <td>${datosAxion.pobla}</td>
                            <td>${datosAxion.valorAseg}</td>
                            <td>${datosAxion.codArt}</td>
                            <td>${data['Nombre']}</td>
                            <td>${data['Cant']}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>${datosAxion.errorp}</td>
                        </tr>`;
                                break;

                            // PHARMARIS COLOMBIA S.A.S
                            case '6':
                                ciudadDest = data['CIUDAD DE ENTREGA'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO PRODUCTO'];
                                telDest = data['0'];
                                valAseg = data['0'];

                                console.log(ciudadDest);

                                const datosPharmaris = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                                    <tr>
                                        <td>${lin}</td>
                                        <td>${datosPharmaris.datanif}</td>
                                        <td>${data['EMPRESA']}</td>
                                        <td>PH${data['NRO_PEDIDO_CTE']}</td>
                                        <td>${data['TIPO DE DOCUMENTO']}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td> - </td>
                                        <td>${data['NIT_DESTINATARIO']}</td>
                                        <td>${data['CLIENTE']}</td>
                                        <td>${data['DIRECCION DE ENTREGA']}</td>
                                        <td>${datosPharmaris.telefDest}</td>
                                        <td>${datosPharmaris.pobla}</td>
                                        <td>${datosPharmaris.valorAseg}</td>
                                        <td>${datosPharmaris.codArt}</td>
                                        <td>${data['DESCRIPCION PRODUCTO']}</td>
                                        <td>${data['CANTIDAD']}</td>
                                        <td>${data['PRESENTACION']}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>${datosPharmaris.errorp}</td>
                                    </tr>`;
                                break;

                            ///// SUIPHAR DE COLOMBIA S.A.S ///////

                            case '7':
                                console.log(cli);
                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosSuipharCol = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                                    <tr>
                                        <td>${lin}</td>
                                        <td>${datosSuipharCol.datanif}</td>
                                        <td>${data['NOMBRE']}</td>
                                        <td>${data['NRO_PEDIDO_CTE']}</td>
                                        <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${data['CODIGO_CLIENTE']}</td>
                                        <td>${data['NIT_DESTINATARIO']}</td>
                                        <td>${data['NOMBRE_DESTINATARIO']}</td>
                                        <td>${data['DIRECCION_DESTINATARIO']}</td>
                                        <td>${datosSuipharCol.telefDest}</td>
                                        <td>${datosSuipharCol.pobla}</td>
                                        <td>${datosSuipharCol.valorAseg}</td>
                                        <td>${datosSuipharCol.codArt}</td>
                                        <td>${data['DESCRIPCION_ARTICULO']}</td>
                                        <td>${data['CANTIDAD UNIDAD1']}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>${datosSuipharCol.errorp}</td>
                                    </tr>`;
                                break;

                            // Caso General (Interfaz Manual) //
                            case '9':
                                //  console.log(cli);

                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = String(data['CODIGO_ARTICULO']); //<td>${datosGenerales.codArt}</td>
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];


                                const datosGenerales = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                });

                                datalineas += `
                     <tr>
                         <td>${lin}</td>
                         <td>${datosGenerales.datanif}</td>
                         <td>${data['NOMBRE']}</td>
                         <td>${data['NRO_PEDIDO_CTE']}</td>
                         <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${data['CODIGO_CLIENTE']}</td>
                         <td>${data['NIT_DESTINATARIO']}</td>
                         <td>${data['NOMBRE_DESTINATARIO']}</td>
                         <td>${data['DIRECCION_DESTINATARIO']}</td>
                         <td>${datosGenerales.telefDest}</td>
                         <td>${datosGenerales.pobla}</td>
                         <td>${datosGenerales.valorAseg}</td>
                         <td>${datosGenerales.codArt}</td>          
                         <td>${data['DESCRIPCION_ARTICULO']}</td>
                         <td>${data['CANTIDAD']}</td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td>${datosGenerales.errorp}</td>
                     </tr>`;
                                break;
                            //////////////////////////////

                            // SISCOL FARMA S.A.S

                            case '10':
                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data[' VALOR ASEGURADO '];

                                console.log(ciudadDest);

                                const datosSiscol = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                     <tr>
                         <td>${lin}</td>
                         <td>${datosSiscol.datanif}</td>
                         <td>${data['NOMBRE']}</td>
                         <td>${data['NRO_PEDIDO_CTE']}</td>
                         <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${data['CODIGO_CLIENTE']}</td>
                         <td>${data['NIT_DESTINATARIO']}</td>
                         <td>${data['NOMBRE_DESTINATARIO']}</td>
                         <td>${data['DIRECCION_DESTINATARIO']}</td>
                         <td>${datosSiscol.telefDest}</td>
                         <td>${datosSiscol.pobla}</td>
                         <td>${datosSiscol.valorAseg}</td>
                         <td>${datosSiscol.codArt}</td>
                         <td>${data['DESCRIPCION_ARTICULO']}</td>
                         <td>${data['CANTIDAD']}</td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td>${datosSiscol.errorp}</td>
                     </tr>`;
                                break;

                            ////////////////////////
                            // XINETIX PHARMA S.A.S        
                            case '13':
                                console.log(cli);

                                ciudadDest = data['Ciudad'];
                                nif = "900710720-6"; 
                                //nif = data['Ident-Cli'];
                                cod_art = data['Prod'];
                                telDest = data[' - '];
                                valAseg = data['Vr-Bruto'];

                                console.log(ciudadDest);

                                const datosXinetic = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                                    <tr>
                                        <td>${lin}</td>
                                        <td>${datosXinetic.datanif}</td>
                                        <td>${data['Nombre-Tipo-Comp ']}</td>
                                        <td>${data['Tipo-Comp']}</td>
                                        <td>${data['Tipo-Comp']}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${data['Cod-Prod']}</td>
                                        <td>${data['Ident-Cli']}</td>
                                        <td>${data['Nombre Cliente']}</td>
                                        <td>${data['Direccion de Entrega']}</td>
                                        <td>${datosXinetic.telefDest}</td>
                                        <td>${datosXinetic.pobla}</td>
                                        <td>${datosXinetic.valorAseg}</td>
                                        <td>${datosXinetic.codArt}</td>
                                        <td>${data['Descripcion']}</td>
                                        <td>${data['Cantidad']}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>${datosXinetic.errorp}</td>
                                    </tr>`;
                                break;


                            // BIOSIDUS COLOMBIA S.A.S
                            case '14':
                                ciudadDest = data['CIUDAD DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO'];
                                telDest = data['TELEFONO DEST'];
                                valAseg = data[' VALOR ASEGURADO '];

                                console.log(ciudadDest);

                                const datosBiosidus = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                                    <tr>
                                        <td>${lin}</td>
                                        <td>${datosBiosidus.datanif}</td>
                                        <td>${data['NOMBRE']}</td>
                                        <td>${data['NRO DOCUMENTO PEDIDO']}</td>
                                        <td>${data['NRO PEDIDO CTE']}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${dia + '-' + mes + '-' + ano}</td>
                                        <td>${data['CODIGO CLIENTE']}</td>
                                        <td>${data['NIT DESTINATARIO']}</td>
                                        <td>${data['NOMBRE DESTINATARIO']}</td>
                                        <td>${data['DIRECCION DESTINATARIO']}</td>
                                        <td>${datosBiosidus.telefDest}</td>
                                        <td>${datosBiosidus.pobla}</td>
                                        <td>${datosBiosidus.valorAseg}</td>
                                        <td>${datosBiosidus.codArt}</td>
                                        <td>${data['DESCRIPCION ARTICULO']}</td>
                                        <td>${data['CANTIDAD']}</td>
                                        <td>${data['PRESENTACION']}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>${datosBiosidus.errorp}</td>
                                    </tr>`;
                                break;
                            ////////////////////////////
                            //// SUIPHAR INTERNATIONAL S.A /////
                            //Problema con la terminacion del archivo en Suiphar International
                            case '15':
                                console.log(cli);

                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosSuipharInt = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                            <tr>
                                <td>${lin}</td>
                                <td>${datosSuipharInt.datanif}</td>
                                <td>${data['NOMBRE']}</td>
                                <td>${data['NRO_PEDIDO_CTE']}</td>
                                <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                                <td>${dia + '-' + mes + '-' + ano}</td>
                                <td>${dia + '-' + mes + '-' + ano}</td>
                                <td>${data['CODIGO_CLIENTE']}</td>
                                <td>${data['NIT_DESTINATARIO']}</td>
                                <td>${data['NOMBRE_DESTINATARIO']}</td>
                                <td>${data['DIRECCION_DESTINATARIO']}</td>
                                <td>${datosSuipharInt.telefDest}</td>
                                <td>${datosSuipharInt.pobla}</td>
                                <td>${datosSuipharInt.valorAseg}</td>
                                <td>${datosSuipharInt.codArt}</td>
                                <td>${data['DESCRIPCION_ARTICULO']}</td>
                                <td>${data['CANTIDAD']}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>${datosSuipharInt.errorp}</td>
                            </tr>`;

                                break;
                            // SERVIER //

                            case '19':
                                ciudadDest = data['CIUDAD_DEST'];
                                 nif = "900639312-1"; 
                                //nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosServier = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                             <tr>
                                 <td>${lin}</td>
                                 <td>${datosServier.datanif}</td>
                                 <td>${data['NOMBRE']}</td>
                                 <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                                 <td>${data['NRO_PEDIDO_CTE']}</td>
                                 <td>${dia + '-' + mes + '-' + ano}</td>
                                 <td>${dia + '-' + mes + '-' + ano}</td>
                                 <td>${data['CODIGO_CLIENTE']}</td>
                                 <td>${data['NIT_DESTINATARIO']}</td>
                                 <td>${data['NOMBRE_DESTINATARIO']}</td>
                                 <td>${data['DIRECCION_DESTINATARIO']}</td>
                                 <td>${datosServier.telefDest}</td>
                                 <td>${datosServier.pobla}</td>
                                 <td>${datosServier.valorAseg}</td>
                                 <td>${datosServier.codArt}</td>
                                 <td>${data['DESCRIPCION_ARTICULO']}</td>
                                 <td>${data['CANTIDAD']}</td>
                                 <td>${data['PRESENTACION']}</td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td>${datosServier.errorp}</td>
                             </tr>`;
                                break;
                            //////////////////////

                            //TODO: Realizar el cargue de recordati, excluyendo la fila 2 del Excel
                            // RECORDATI //

                            case '28':
                                rowObject.splice(2, 1)
                                console.log(cli);

                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosRecordati = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                        <tr>
                            <td>${lin}</td>
                            <td>${datosRecordati.datanif}</td>
                            <td>${data['NOMBRE']}</td>
                            <td>${data['NRO_PEDIDO_CTE']}</td>
                            <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${data['CODIGO_CLIENTE']}</td>
                            <td>${data['NIT_DESTINATARIO']}</td>
                            <td>${data['NOMBRE_DESTINATARIO']}</td>
                            <td>${data['DIRECCION_DESTINATARIO']}</td>
                            <td>${datosRecordati.telefDest}</td>
                            <td>${datosRecordati.pobla}</td>
                            <td>${datosRecordati.valorAseg}</td>
                            <td>${datosRecordati.codArt}</td>
                            <td>${data['DESCRIPCION_ARTICULO']}</td>
                            <td>${data['CANTIDAD']}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>${datosRecordati.errorp}</td>
                        </tr>`;

                                break;



                            //  GEDEON RICHTER COLOMBIA S.A.S //
                            case '30':
                                console.log(cli);

                                ciudadDest = data['Ciudad'];
                                nif = data['Nit'];
                                cod_art = data['Codigo articulo'];
                                telDest = data['0'];
                                valAseg = data['Valor declarado'];


                                const datosGedeon = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })


                                datalineas += `
                     <tr>
                         <td>${lin}</td>
                         <td>${datosGedeon.datanif}</td>
                         <td>${data['Nombre']}</td>
                         <td>${data['Codigo']}</td>
                         <td>${data['Nro Doc Pedido']}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${data['Codigo Cliente']}</td>
                         <td> - </td>
                         <td>${data['Destinatario']}</td>
                         <td>${data['Direccion destinatario']}</td>
                         <td>${datosGedeon.telefDest}</td>
                         <td>${datosGedeon.pobla}</td>
                         <td>${datosGedeon.valorAseg}</td>
                         <td>${datosGedeon.codArt}</td>
                         <td>${data['Descripcion articulo']}</td>
                         <td>${data['Cantidad']}</td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td>${datosGedeon.errorp}</td>
                     </tr>`;
                                break;
                            // ASCEND LABORATORIES S.A.S //
                            case '31':
                                console.log(cli);

                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['0'];


                                const datosAscend = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                         <tr>
                             <td>${lin}</td>
                             <td>${datosAscend.datanif}</td>
                             <td>${data['NOMBRE']}</td>
                             <td>${data['NRO_PEDIDO_CTE']}</td>
                             <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                             <td>${dia + '-' + mes + '-' + ano}</td>
                             <td>${dia + '-' + mes + '-' + ano}</td>
                             <td>${data['CODIGO_CLIENTE']}</td>
                             <td>${data['NIT_DESTINATARIO']}</td>
                             <td>${data['NOMBRE_DESTINATARIO']}</td>
                             <td>${data['DIRECCION_DESTINATARIO']}</td>
                             <td>${datosAscend.telefDest}</td>
                             <td>${datosAscend.pobla}</td>
                             <td>${datosAscend.valorAseg}</td>
                             <td>${datosAscend.codArt}</td>
                             <td>${data['DESCRIPCION_ARTICULO']}</td>
                             <td>${data['CANTIDAD']}</td>
                             <td>${data['PRESENTACION']}</td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td>${datosAscend.errorp}</td>
                         </tr>`;
                                break;

                            // LUNDBECK COLOMBIA S.A.S //
                            case '32':
                                console.log(cli);

                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosLundbeck = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })
                                datalineas += `
                        <tr>
                            <td>${lin}</td>
                            <td>${datosLundbeck.datanif}</td>
                            <td>${data['NOMBRE']}</td>
                            <td>${data['NRO_PEDIDO_CTE']}</td>
                            <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${dia + '-' + mes + '-' + ano}</td>
                            <td>${data['CODIGO_CLIENTE']}</td>
                            <td>${data['NIT_DESTINATARIO']}</td>
                            <td>${data['NOMBRE_DESTINATARIO']}</td>
                            <td>${data['DIRECCION_DESTINATARIO']}</td>
                            <td>${datosLundbeck.telefDest}</td>
                            <td>${datosLundbeck.pobla}</td>
                            <td>${datosLundbeck.valorAseg}</td>
                            <td>${datosLundbeck.codArt}</td>
                            <td>${data['DESCRIPCION_ARTICULO']}</td>
                            <td>${data['CANTIDAD']}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>${datosLundbeck.errorp}</td>
                        </tr>`;
                                break;
                            // COSMETIKA S.A.S ///
                            case '33':
                                ciudadDest = data['CIUDAD_DEST'];
                                nif = data['NIT'];
                                cod_art = data['CODIGO_ARTICULO'];
                                telDest = data['TELEFONO_DEST'];
                                valAseg = data['VALOR_ASEGURADO'];

                                console.log(ciudadDest);

                                const datosGlam = await procesarDatosSwitch({
                                    ciudad: ciudadDest,
                                    nif: nif,
                                    codArt: cod_art,
                                    tel_dest: telDest,
                                    val_aseg: valAseg

                                })

                                console.log(cli);
                                datalineas += `
                     <tr>
                         <td>${lin}</td>
                         <td>${datosGlam.datanif}</td>
                         <td>${data['NOMBRE']}</td>
                         <td>${data['NRO_PEDIDO_CTE']}</td>
                         <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${dia + '-' + mes + '-' + ano}</td>
                         <td>${data['CODIGO_CLIENTE']}</td>
                         <td>${data['NIT_DESTINATARIO']}</td>
                         <td>${data['NOMBRE_DESTINATARIO']}</td>
                         <td>${data['DIRECCION_DESTINATARIO']}</td>
                         <td>${datosGlam.telefDest}</td>
                         <td>${datosGlam.pobla}</td>
                         <td>${datosGlam.valorAseg}</td>
                         <td>${datosGlam.codArt}</td>
                         <td>${data['DESCRIPCION_ARTICULO']}</td>
                         <td>${data['CANTIDAD']}</td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td></td>
                         <td>${datosGlam.errorp}</td>
                     </tr>`;
                                break;

                        }
                        //   datalineas += `
                        //     <tr>
                        //         <td>${lin}</td>
                        //         <td>${data_nif}</td>
                        //         <td>${data['NOMBRE']}</td>
                        //         <td>${data['NRO_PEDIDO_CTE']}</td>
                        //         <td>${data['NRO_DOCUMENTO_PEDIDO']}</td>
                        //         <td>${dia+'-'+mes+'-'+ano}</td>
                        //         <td>${dia+'-'+mes+'-'+ano}</td>
                        //         <td>${data['CODIGO_CLIENTE']}</td>
                        //         <td>${data['NIT_DESTINATARIO']}</td>
                        //         <td>${data['NOMBRE_DESTINATARIO']}</td>
                        //         <td>${data['DIRECCION_DESTINATARIO']}</td>
                        //         <td>${vartel}</td>
                        //         <td>${pobla}</td>
                        //         <td>${varvaseg}</td>
                        //         <td>${codArt}</td>
                        //         <td>${data['DESCRIPCION_ARTICULO']}</td>
                        //         <td>${data['CANTIDAD']}</td>
                        //         <td></td>
                        //         <td></td>
                        //         <td></td>
                        //         <td></td>
                        //         <td></td>
                        //         <td></td>
                        //         <td></td>
                        //         <td>${errorp}</td>
                        //     </tr>`;
                        lin++;
                        $('#lineas').html(datalineas);
                    });

                });
            };
            fileReader.readAsBinaryString(selectedFile);
        }

    }
}

async function valida_poblacion(poblacion) {
    let pobla = poblacion, resultp = '';
    return await $.get('back-end/verificador/validaciones.php?pobla=' + pobla);
}

async function valida_nif(nif) {
    let dato_nif = nif;
    return await $.get('back-end/verificador/validaciones.php?nif=' + dato_nif, function (response) {
        console.log("Respuesta codigo:" + response);
    });
}

async function valida_codArt(codArt) {
    let dataCodArt = codArt;
    console.log("Dato a enviar" + dataCodArt);
    return await $.get('back-end/verificador/validaciones.php?cod_art=' + dataCodArt, function (response) {
        console.log("Respuesta" + response);
    });


}


async function traerUsuarioAcceso() {
    return await $.get(
        `back-end/recep_entre_muestras_ip6.php?traer_permisos_acceso=all`
    );
}

$(document).ready(function () {
    $('#select-bodega').select2();
    $('#select-cliente').select2();

});

//  PROYECTO VERIFICADOR


/// FUNCIONAMIENTO ESTILOS ////

// Funcion del cierre de detalles modal //
function appendAlert(message, type) {
    const alertPlaceholder = document.getElementById('liveAlertPlaceholder');
    const wrapper = document.createElement('div');
    wrapper.innerHTML = [
        `<div class="alert alert-${type} alert-dismissible" role="alert">`,
        `   <div>${message}</div>`,
        '   <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>',
        '</div>'
    ].join('');

    alertPlaceholder.append(wrapper);

    setTimeout(() => {
        wrapper.remove();
        location.reload()
    }, 800);
}

document.addEventListener('DOMContentLoaded', function () {
    const alertTrigger = document.getElementById('upd-modal');
    if (alertTrigger) {
        alertTrigger.addEventListener('click', () => {
            appendAlert('', '');
        });
    }
});

/// Funcion del cierre de confirmar modal //

function mostrarData() {
    document.getElementById("date_id").classList.add("ocultar");
    setTimeout(() => {
        document.getElementById("date_id").style.display = "none";
        document.getElementById("form-data").style.display = "flex";
        document.getElementById("form-data").classList.add("mostrar");
    }, 500);
}

function confirmarCita() {
    document.getElementById("date_id").classList.add("ocultar");
    setTimeout(() => {
        document.getElementById("date_id").style.display = "none";
        document.getElementById("conf-btn").style.display = "flex";
        document.getElementById("conf-btn").classList.add("mostrar");
    }, 500);
}

function resetModal() {
    document.getElementById("date_id").style.display = "flex";
    document.getElementById("date_id").classList.remove("ocultar");
    document.getElementById("form-data").style.display = "none";
    document.getElementById("form-data").classList.remove("mostrar");
    document.getElementById("conf-btn").style.display = "none";
    document.getElementById("conf-btn").classList.remove("mostrar");
}

document.getElementById('modal_confirmar').addEventListener('hidden.bs.modal', function () {
    resetModal();
});


function reseteo() {
    console.log("Prueba")
    let contenido = ` 
                    <div class="date_modal" id="date_id">
                <label for="">¿Tiene cita?</label>
                <div class="options_modal">
                    <button class="btn btn-success" onclick="mostrarDataAll('modalConfirmarTodos')">SI</button>
                    <button class="btn btn-danger" onclick="confirmarCitaAll('modalConfirmarTodos')">NO</button>
                </div>
            </div>

            <div class="form-group" id="form-data" style="display: none">
                <label>Fecha de la cita</label>
                <input type="date" name="" class="form-control" id="">
                <label>Hora de la cita</label>
                <input type="time" name="" class="form-control" id="">
                <div class="btn-conf">
                    <button onclick="enviarDatosConfirmarTodos()" id="agendamiento_cita_all" class="btn btn-success">Confirmar</button>
                </div>
            </div>

            <div class="form-group" id="conf-btn" style="display: none">
                <button onclick="enviarStatusTodos()" class="btn btn-success">Confirmar</button>
            </div>
    `
    $("#body-modal").html(contenido);
}


// Funcion del cierre de confimar todos - modal 

function mostrarDataAll(modalId) {
    const modal = document.getElementById(modalId);
    const dateId = modal.querySelector("#date_id");
    const formData = modal.querySelector("#form-data");

    dateId.classList.add("ocultar");
    setTimeout(() => {
        dateId.style.display = "none";
        formData.style.display = "flex";
        formData.classList.add("mostrar");
    }, 500);
}

function confirmarCitaAll(modalId) {
    const modal = document.getElementById(modalId);
    const dateId = modal.querySelector("#date_id");
    const confBtn = modal.querySelector("#conf-btn");
    dateId.classList.add("ocultar");
    setTimeout(() => {
        dateId.style.display = "none";
        confBtn.style.display = "flex";
        confBtn.classList.add("mostrar");
    }, 500);
}

function resetModalAll(modalId) {
    const modal = document.getElementById(modalId);
    const dateId = modal.querySelector("#date_id");
    const formData = modal.querySelector("#form-data");
    const confBtn = modal.querySelector("#conf-btn");
    console.log("Bton confirmar" + confBtn);

    dateId.style.display = "flex";
    dateId.classList.remove("ocultar");
    formData.style.display = "none";
    formData.classList.remove("mostrar");
    confBtn.style.display = "none";
    confBtn.classList.remove("mostrar");
}

// Generalizamos el evento de reseteo para cuando el modal se cierra
document.getElementById('modalConfirmarTodos').addEventListener('hidden.bs.modal', function () {
    resetModalAll('modalConfirmarTodos');
});

////////////////////////////////////////




// Función para enviar correo usando jQuery y retornar una promesa
function enviarCorreo(datos) {
    return $.post(`back-end/verificador/mailer.php`, { datos });
}

// Función para procesar verificación usando jQuery y retornar una promesa 
function procesarVerificador(datos) {
    let user = $("#datocliente").val();
    let bodega = $("#bodega").val();
    console.log(user);
    return $.post(`back-end/verificador/procesar_verificador.php`, { datos, user, bodega });
}

// Verificador - Lectura de datos
async function lecturadatos() {
    const tabla = document.getElementById('list_pedidos');
    const datos = [];
    const filas = tabla.rows;
    for (let i = 1; i < filas.length; i++) {
        const fila = filas[i];
        const celdas = fila.cells;
        const filaDatos = [];
        for (let j = 0; j < celdas.length; j++) {
            const celda = celdas[j];
            filaDatos.push(celda.textContent.trim());
        }
        datos.push(filaDatos);
    }
    console.log('Datos:', datos);
    try {
        const mailerResponse = await enviarCorreo(datos);
        console.log('Mailer response:', mailerResponse);
        const verificadorResponse = await procesarVerificador(datos);
        console.log('Verificador response:', verificadorResponse);

        // Recargar la página
        setTimeout(() => {
            location.reload();
        }, 0);
    } catch (error) {
        console.error('Error en el proceso:', error);
    }
}


// Verificador- Consulta tabla//

function estructuraTabla(cli) {
    let user = cli;
    $.get(`back-end/verificador/procesar_verificador.php?consul_verificador=true&user=` + user, function (response) {
        console.log(response);
        let o = response;


        let body = ``;
        o.forEach(item => {
            body += `
            <tr>
                <td><input type="checkbox" class="pedido_checkbox" value="${item[0].value}"></input></td>
                <td>${item[0].value}</td>
                <td>${item[1].value}</td>
                <td>${item[2].value}</td>
                <td>${item[3].value}</td>    
                <td>${item[4].value}</td>    
                <td>${item[5].value}</td>    
                <td>${item[6].value}</td>
                <td></td>
                <td>${item[8].value}</td>
                                     
            </tr>
            `
        });
        $('#lineas').html(body);

        $('#tabla_encabezado').html(header);


    });
}
 function checkFunAll() { let checkboxes = document.querySelectorAll('input[type=checkbox]');     let allChecked = Array.from(checkboxes).every(check => check.checked);         checkboxes.forEach(check => check.checked = !allChecked); 
 document.getElementById('toggleButton').innerText = allChecked ? 'Seleccionar' : 'Deseleccionar'; }
 
//function checkFunAll() {     let checkboxes = document.querySelectorAll('input[type=checkbox]:not(#toggleCheckbox)');     let allChecked = Array.from(checkboxes).every(check => check.checked);         checkboxes.forEach(check => check.checked = !allChecked);     
//document.getElementById('toggleCheckbox').checked = !allChecked;     document.getElementById('toggleLabel').innerHTML = ` <input type="checkbox" id="toggleCheckbox" onclick="checkFunAll()" ${!allChecked ? 'checked' : ''}> ${!allChecked ? 'Deseleccionar' : 'Seleccionar'} `; }

//function checkAll() {console.log('prueba'); document.querySelectorAll('input[type=checkbox]').forEach(function (checkElement) { checkElement.checked = true; }); }
//function uncheckAll() {console.log('prueba'); document.querySelectorAll('input[type=checkbox]').forEach(function (checkElement) { checkElement.checked = false; }); }

// function checkAll() {
//     let isChecked = document.getElementById("seleccionar_todos").checked;
//     document.querySelectorAll(".pedido_checkbox").forEach(el => el.checked = isChecked);
// }

// document.addEventListener("DOMContentLoaded", function () {
//     document.getElementById("seleccionar_todos").addEventListener("change", checkAll);
// });

// Esperar a que el DOM esté completamente cargado
document.addEventListener("DOMContentLoaded", function() {
console.log("DOM cargado correctamente");
iniciarEventos();
});

// Función para inicializar los eventos
function iniciarEventos() {
    const button = document.getElementById("gg");
    if (button) {
        button.addEventListener("click", redireccionar());
    } else {
        console.error("Error: No se encontró el botón");
    }
}

// Función para redirigir a otra página
function redireccionar() {
    window.location.href = "http://129.146.151.214:8080/devorion/main.php?verificador"; 
}

// Llamar a la función para inicializar eventos después de que el DOM se haya cargado
document.addEventListener("DOMContentLoaded", iniciarEventos);




//  DETALLES MODAL

function setDataModalVerificador(NRO_PEDIDO_CTE) {
    console.log(NRO_PEDIDO_CTE);
    $.get(`back-end/verificador/procesar_verificador.php?consul_modal&NRO_PEDIDO_CTE=${NRO_PEDIDO_CTE}`,
        function (response) {
            let data = JSON.parse(response);
            let body = ``;

            data.forEach((item, index) => {
                body += `
                    <tr>
                        <td>${item.ID_CONS}</td>
                        <td>${item.CODIGO_ARTICULO}</td>
                        <td>${item.DESCRIPCION_ARTICULO}</td>
                        <td>${item.CANTIDAD}</td>
                        <td>${item.NRO_LOTE}</td>
                        <td>
                            <select class="select-verificador" data-index="${index}"></select>
                        </td>
                    </tr>
                    `
            });

            $("#detalle_pedido_body").html(body);

            //document.querySelectorAll('.select-verificador').forEach(select => {
            setDataSelectVerificador();
            // });
        }
    );
}

function setDataSelectVerificador(selectElement) {
    $.get(`back-end/verificador/procesar_verificador.php?consul_select_modal`, function (response) {
        let data = JSON.parse(response);

        let options = ``;
        console.log(data);

        data.forEach(item => {
            options += `<option value="${item.calificacion}">${item.descripcion}</option>`
        })

        document.querySelectorAll('.select-verificador').forEach(select => {
            $(select).html(options);
        });

        document.querySelectorAll('.select-verificador').forEach(select => {
            $(select).on('change', function () {
                const selectedValue = $(this).val();

                const selectedIndex = parseInt($(this).data('index'));
                // funcion para seleccionar todos los bloqueos sean iguales

                //document.querySelectorAll('.select-verificador').forEach(selectToUpdate => {
                //const currentIndex = parseInt($(selectToUpdate).data('index'));
                // if (currentIndex >= selectedIndex) {
                //     $(selectToUpdate).val(selectedValue);
                //  }

                // $(selectToUpdate).val(selectedValue);
                // });
            });
        });
    });
}

function actualizarDatosTabla() {
    let datosActualizar = [];
    $('#detalle_pedido_body tr').each(function () {
        let fila = $(this);
        let id_cons = fila.find('td:eq(0)').text();
        let codigoArticulo = fila.find('td:eq(1)').text();
        let descripcionArticulo = fila.find('td:eq(2)').text();
        let cantidad = fila.find('td:eq(3)').text();
        let lote = fila.find('td:eq(4)').text();
        let bloqueo = fila.find('select.select-verificador').val();

        datosActualizar.push({
            id_cons: id_cons,
            codigoArticulo: codigoArticulo,
            descripcionArticulo: descripcionArticulo,
            cantidad: cantidad,
            lote: lote,
            bloqueo: bloqueo
        });
    });

    $.post(`back-end/verificador/procesar_verificador.php`, { update_datos: datosActualizar }, function (response) {
        console.log(response);
        appendAlert('Datos actualizados', 'success');

        $('#tablaDetalle1').modal('hide');
    });
}

//Confirmacion Modal - Funcionalidad

var consecutivo = null, codigoCliente = null, pedido = null, nombreDestinatario = null, fechaPedido = null;

function actualizarDatosConfirmar(CONSECUTIVO, CODIGO_CLIENTE, PEDIDO, NOMBRE_DESTINATARIO, FECHA_PEDIDO) {
    consecutivo = CONSECUTIVO;
    codigoCliente = CODIGO_CLIENTE;
    pedido = PEDIDO;
    nombreDestinatario = NOMBRE_DESTINATARIO;
    fechaPedido = FECHA_PEDIDO;
    console.log("Datos capturados:", consecutivo, codigoCliente, pedido, nombreDestinatario, fechaPedido);
}

function enviarDatosConfirmar() {
    let fechaCita = document.querySelector('#form-data input[type="date"]').value;
    let horaCita = document.querySelector('#form-data input[type="time"]').value;


    let datosActualizar = {
        fecha: fechaCita,
        hora: horaCita,
        codigo_cliente: codigoCliente,
        pedido: pedido,
        nombre_destinatario: nombreDestinatario,
        fecha_pedido: fechaPedido
    }
    // Verificar los datos a enviar
    console.log("Datos a enviar:", datosActualizar);

    $.post(`back-end/verificador/procesar_verificador.php`, { update_date: datosActualizar }, function (response) {
        console.log("Respuesta del servidor:", response);
        $('#modal_confirmar').modal('hide');
        setTimeout(() => {
            Swal.fire({
                title: "Alerta Pedido",
                text: "pedido cargado correctamente.",
                icon: "success",
                timer: 3000
            }).then((result) => {
                location.reload();
            });

        }, 800);


    }, 'json');

}

function enviarStatus() {
    let datosActualizar = {
        codigo_cliente: codigoCliente,
        pedido: pedido,
        nombre_destinatario: nombreDestinatario,
        fecha_pedido: fechaPedido
    }


    console.log(datosActualizar);

    $.post(`back-end/verificador/procesar_verificador.php`, { update_status: datosActualizar }, function (response) {
        console.log("Respuesta del servidor:", response);
        $('#modal_confirmar').modal('hide');
        setTimeout(() => {
            Swal.fire({
                title: "Alerta Pedido",
                text: "pedido cargado correctamente.",
                icon: "success",
                timer: 3000
            }).then((result) => {
                location.reload();
            });
        }, 800);
    }, 'json');
}

//  Confirmacion Multiple - Modal

function enviarDatosConfirmarTodos() {
    console.log("Función ejecutada");

    let pedidosSeleccionados = [];

    document.querySelectorAll(".pedido_checkbox:checked").forEach(checkbox => {
        let fila = checkbox.closest('tr');


        let fechaCita = document.querySelector('#modalConfirmarTodos #form-data input[type="date"]').value || 'Sin fecha';
        let horaCita = document.querySelector('#modalConfirmarTodos #form-data input[type="time"]').value || 'Sin hora';

        console.log("Fecha cita:", fechaCita);
        console.log("Hora cita:", horaCita);

        let consecutivo = fila.cells[1] ? fila.cells[1].textContent.trim() : 'Sin consecutivo';
        let codigoCliente = fila.cells[2] ? fila.cells[2].textContent.trim() : 'Sin código cliente';
        let pedido = fila.cells[3] ? fila.cells[3].textContent.trim() : 'Sin pedido';
        let nombreDestinatario = fila.cells[4] ? fila.cells[4].textContent.trim() : 'Sin destinatario';
        let fechaPedido = fila.cells[5] ? fila.cells[5].textContent.trim() : 'Sin fecha pedido';

        console.log("Datos capturados:", {
            consecutivo,
            codigoCliente,
            pedido,
            nombreDestinatario,
            fechaPedido
        });


        let pedidoData = {
            consecutivo: consecutivo,
            codigo_cliente: codigoCliente,
            pedido: pedido,
            nombre_destinatario: nombreDestinatario,
            fecha_pedido: fechaPedido,
            fecha: fechaCita,
            hora: horaCita
        };

        console.log("Pedido Data: ", pedidoData);

        pedidosSeleccionados.push(pedidoData);
    });

    if (pedidosSeleccionados.length > 0) {
        console.log("Pedidos seleccionados:", pedidosSeleccionados);


        $.post(`back-end/verificador/procesar_verificador.php`, { updateAllDate: pedidosSeleccionados }, function (response) {
            console.log("Respuesta del servidor:", response);
            $('#modalConfirmarTodos').modal('hide');
            setTimeout(() => {
                Swal.fire({
                    title: "Alerta Pedido",
                    text: "pedidos cargados con exito.",
                    icon: "success",
                    timer: 3000
                })
                .then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    location.reload();    
                  });
                
            }, 800);
        }, 'json');
    } else {
        Swal.fire({
            title: "Alerta Pedido",
            text: "No se seleccionaron pedidos.",
            icon: "warning",
            timer: 3000
        });

    }
}

function enviarStatusTodos() {
    console.log("Función ejecutada");

    let pedidosSeleccionados = [];

    document.querySelectorAll(".pedido_checkbox:checked").forEach(checkbox => {
        let fila = checkbox.closest('tr');


        let fechaCita = document.querySelector('#modalConfirmarTodos #form-data input[type="date"]').value || 'Sin fecha';
        let horaCita = document.querySelector('#modalConfirmarTodos #form-data input[type="time"]').value || 'Sin hora';

        console.log("Fecha cita:", fechaCita);
        console.log("Hora cita:", horaCita);

        let consecutivo = fila.cells[1] ? fila.cells[1].textContent.trim() : 'Sin consecutivo';
        let codigoCliente = fila.cells[2] ? fila.cells[2].textContent.trim() : 'Sin código cliente';
        let pedido = fila.cells[3] ? fila.cells[3].textContent.trim() : 'Sin pedido';
        let nombreDestinatario = fila.cells[4] ? fila.cells[4].textContent.trim() : 'Sin destinatario';
        let fechaPedido = fila.cells[5] ? fila.cells[5].textContent.trim() : 'Sin fecha pedido';

        console.log("Datos capturados:", {
            consecutivo,
            codigoCliente,
            pedido,
            nombreDestinatario,
            fechaPedido
        });


        let pedidoData = {
            consecutivo: consecutivo,
            codigo_cliente: codigoCliente,
            pedido: pedido,
            nombre_destinatario: nombreDestinatario,
            fecha_pedido: fechaPedido,
            fecha: fechaCita,
            hora: horaCita
        };

        console.log("Pedido Data: ", pedidoData);

        pedidosSeleccionados.push(pedidoData);

    });

    if (pedidosSeleccionados.length > 0) {
        console.log("Pedidos seleccionados:", pedidosSeleccionados);

        $.post(`back-end/verificador/procesar_verificador.php`, { updateAllStatus: pedidosSeleccionados }, function (response) {
            console.log("Respuesta del servidor:", response);
            $('#modalConfirmarTodos').modal('hide');
            setTimeout(() => {
                Swal.fire({
                    title: "Alerta Pedido",
                    text: "pedido cargado correctamente.",
                    icon: "success",
                    timer: 3000
                }).then((result) => {
                    location.reload();
                });
            }, 800);
        }, 'json');
    } else {
        Swal.fire({
            title: "Alerta Pedido",
            text: "No se seleccionaron pedidos.",
            icon: "warning",
            timer: 3000
        });
    }

}


function eliminaSeleccion() {
    console.log("Función ejecutada");

    let pedidosSeleccionados = [];

    // Recorre todos los checkboxes marcados
    document.querySelectorAll(".pedido_checkbox:checked").forEach(checkbox => {
        let fila = checkbox.closest('tr'); // Encuentra la fila más cercana

        let consecutivo = fila.cells[1] ? fila.cells[1].textContent.trim() : 'Sin consecutivo';
        let codigoCliente = fila.cells[2] ? fila.cells[2].textContent.trim() : 'Sin código cliente';
        let pedido = fila.cells[3] ? fila.cells[3].textContent.trim() : 'Sin pedido';

        console.log("Datos capturados:", { consecutivo, codigoCliente, pedido });

        let pedidoData = {
            consecutivo: consecutivo,
            codigo_cliente: codigoCliente,
            pedido: pedido
        };

        pedidosSeleccionados.push(pedidoData);
    });

    if (pedidosSeleccionados.length > 0) {
        console.log("Pedidos seleccionados:", pedidosSeleccionados);

        // Mostrar la alerta de confirmación con SweetAlert2
        Swal.fire({
            title: "¿Estás seguro?",
            text: "¡No podrás revertir esta acción!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "No, cancelar",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, enviar la petición AJAX
                $.post(`back-end/verificador/procesar_verificador.php`, {
                    deleteAllStatus: pedidosSeleccionados
                }, function (response) {
                    console.log("Respuesta del servidor:", response);

                    // Mostrar alerta de éxito
                    Swal.fire({
                        title: "¡Eliminado!",
                        text: "Los pedidos han sido eliminados correctamente.",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });

                    $('#modalConfirmarTodos').modal('hide');

                    // Recargar la página después de un tiempo
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }, 'json');
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // Si el usuario cancela, mostrar alerta
                Swal.fire({
                    title: "Cancelado",
                    text: "Tus pedidos están a salvo 😊",
                    icon: "error",
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    } else {
        console.log("No se seleccionaron pedidos.");

        // Mostrar alerta de advertencia si no hay pedidos seleccionados
        Swal.fire({
            title: "Ningún pedido seleccionado",
            text: "Por favor, selecciona al menos un pedido para eliminar.",
            icon: "warning",
            timer: 1500,
            showConfirmButton: false
        });
    }
}
