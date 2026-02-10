// CONSULTAR TABLA ORDEN DE TRANSPORTE

function tablaPendientes(estado) {
  $.get(`back-end/crossdocking/crossdocking.php`, { estado: estado }, function(response){
    let datos = JSON.parse(response); 
    console.log(datos); 
    let tableContent = '';
    datos.forEach(function(row){
     let botones = '';
        if(estado == 'PENDIENTE POR DESPACHAR'){
        botones = `
            <a href="#" onclick="accionBotonEstado('${row.doc_comer}', '${row.estado}', '${row.tipo_servicio}')" data-toggle="modal" data-target="#modal_bultos" 
            class="button btn ${obtenerClaseBotonEstado(row.estado)} btn-sm ml-2 button-icon rounded-small">
              <i class="${obtenerIconoEstado(row.estado)} fa-2x"></i>
            </a>
      <a href="#" onclick="abrirModalServicio('${row.doc_comer}', '${row.doc_comer}')" class="btn btn-warning btn-sm ml-2" title="Cambiar tipo servicio">
                      <i class="fas fa-truck"></i>
                    </a>
          
        `;
    
        tableContent += `
            <tr>
              <td>
                ${botones}
              </td>
              <td>${row.doc_comer}</td>
              <td>${row.tipo_servicio}</td>
         <td>${row.agencia}</td>
              <td>${row.fe_creac}</td>
              <td>${row.cliente}</td>
              <td>${row.direccion}</td>
              <td>${row.ciudad_destino}</td>
              <td>${row.frio}</td>
              <td>${row.seco}</td>
              <td><span class="${obtenerClaseEstado(row.estado)}">${row.estado}</span></td>
            </tr>
        `;

    }else{
       botones = `
            <a href="#" onclick="accionBotonEstado('${row.doc_comer}', '${row.estado}', '${row.tipo_servicio}')" data-toggle="modal" data-target="#modal_bultos" 
            class="button btn ${obtenerClaseBotonEstado(row.estado)} btn-sm ml-2 button-icon rounded-small">
              <i class="${obtenerIconoEstado(row.estado)} fa-2x"></i>
            </a>
      
        `;
    
        tableContent += `
            <tr>
              <td>
                ${botones}
              </td>
              <td>${row.doc_comer}</td>
              <td>${row.tipo_servicio}</td>
              <td>${row.fe_creac}</td>
              <td>${row.cliente}</td>
              <td>${row.direccion}</td>
              <td>${row.ciudad_destino}</td>
              <td>${row.frio}</td>
              <td>${row.seco}</td>
              <td><span class="${obtenerClaseEstado(row.estado)}">${row.estado}</span></td>
            </tr>
        `;
    }
    
    

    });

    $('#filas-pedidos').html(tableContent);   
  }).fail(function(error) {
    console.log('Error en la solicitud:', error);
  });
}
async function accionBotonEstado(doc_comer, estado, servicio) {
    if (estado === 'FINALIZADO SIN IMPRESIÓN') {
        await $.get(`back-end/crossdocking/crossdocking.php?pedido=${doc_comer}`, async function (response) {
                let o = JSON.parse(response);
                o = o[0];
                console.log(o);

                if (o.estado == 200) {
                    // Abrir ventana con el PDF
                    await window.open(`${ENDPOINT}back-end/bulto_verificar/etiqueta_crossdocking.php?numero_pedido=${doc_comer}`);

                    // Refrescar página después
                    setTimeout(() => {
             $('#modal_bultos').modal('hide');
                        tablaPendientes('CARGADO');
                    }, 1500);
                } else {
                    Swal.fire('Error al generar etiquetas', 'Por favor contactar a soporte.', 'info');
                }
            });
    } else {
    if(estado === 'CARGADO'){
      // 🔥 Abrir el modal normal
      imprimirDatos(doc_comer, servicio);
      
    }else{
      
      
       Swal.fire({
        title: `¿Confirmar el pedido ${doc_comer}?`,
        text: "Esta seguro de ejecutar la accion",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, ejecutar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('back-end/crossdocking/crossdocking.php', {
            procesar_pedido: 'recepcionar_pedido_directo',
            pedido_procesa: doc_comer,
            estado_actual:estado
          }, function(response) {
            let res = JSON.parse(response);
            if (res.success) {
              Swal.fire('Éxito', res.message, 'success');
              tablaPendientes(estado);
            } else {
              Swal.fire('Error', res.message, 'error');
            }
          });
        }
      });
    }
    }
}

async function savePeso() {
    let tipo = '';

    // Esperar el peso antes de seguir
    const peso = await obtenerPesoBalanza();

    if (!peso || isNaN(peso)) {
        alert('No existe peso');
        return;
    }

    if (document.getElementById('frio').classList.contains('activo')) {
        tipo = 2;
    } else if (document.getElementById('seco').classList.contains('activo')) {
        tipo = 1;
    } else {
        alert('Por favor seleccione FRÍO o SECO');
        return;
    }

    const cajaSeleccionada = document.querySelector('.caja-opcion.activo');
    if (!cajaSeleccionada) {
        alert('Por favor seleccione un tipo de caja');
        return;
    }

    const numeroPedido = document.getElementById('pedido').innerText.trim();
    const numeroGuia = document.getElementById('guia').innerText.trim();

    const idCaja = cajaSeleccionada.getAttribute('data-id');
    const tipoServicio = $('#tipoServicioSelect').val();

    // Enviar por AJAX
    fetch('back-end/crossdocking/crossdocking.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'tipo_v=' + encodeURIComponent(tipo)
            + '&id_caja=' + encodeURIComponent(idCaja)
            + '&bulto=1'
            + '&peso=' + encodeURIComponent(peso) // Usamos el peso leído
            + '&numero_pedido=' + encodeURIComponent(numeroPedido)
            + '&numero_guia=' + encodeURIComponent(numeroGuia)
            + '&tipoServicio=' + encodeURIComponent(tipoServicio)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Información guardada correctamente ✅');
            actualizarTotalBultos(numeroPedido);
        } else {
            alert('Error al guardar ❌');
        }
    })
    .catch(error => {
        console.error('Error en la petición:', error);
    });
}

let pedidoActual = '';
let tipoServicioActual = '';

function abrirModalManual(pedido, guia, tipoServicio) {
  pedidoActual = pedido;
  tipoServicioActual = tipoServicio;
  // Inicializa los campos únicos del modal manual
  document.getElementById('pedido_manual').innerText = pedido;
  document.getElementById('guia_manual').innerText = guia;
  document.getElementById('totalBultos_manual').innerText = '0';
  $('#tipoServicioSelect_manual').val(tipoServicio);
  document.getElementById('cajasTotales').value = 0;
  document.getElementById('cajasFrio').value = 0;
  document.getElementById('cajasSeco').value = 0;
  document.getElementById('pesoTotal').value = 0;
  // Si quieres mostrar el total de bultos real, puedes hacer una consulta AJAX aquí y actualizar totalBultos_manual
}

function imprimirDatos(valor, servicio) {
    console.log('imprimirDatos()', { valor, servicio });

  pedidoActual = valor; // <--- agrega esto
  tipoServicioActual = servicio; // <--- agrega esto
  document.getElementById('pedido').innerText = valor;
  document.getElementById('guia').innerText = valor;
  $('#tipoServicioSelect').val(servicio);
  actualizarTotalBultos(valor);
  limpiarSeleccionCajas();
  $('#peso').val('');
  seco.classList.remove('activo');
  frio.classList.remove('activo');
}

function mostrarSeccion(seccion) {
    console.log('mostrarSeccion()', { seccion, pedidoActual, tipoServicioActual });

  document.getElementById('tab-bultos').classList.remove('active');
  document.getElementById('tab-cajas').classList.remove('active');
  document.getElementById('seccion-bultos').style.display = 'none';
  document.getElementById('seccion-cajas').style.display = 'none';
  if (seccion === 'bultos') {
    document.getElementById('tab-bultos').classList.add('active');
    document.getElementById('seccion-bultos').style.display = '';
  } else {
    document.getElementById('tab-cajas').classList.add('active');
    document.getElementById('seccion-cajas').style.display = '';
  }
  // 🔥 Siempre llena los campos al cambiar de tab
  if (pedidoActual) {
    imprimirDatos(pedidoActual, tipoServicioActual);
  }
}

function limpiarSeleccionCajas() {
    const cajas = document.querySelectorAll('.caja-opcion');
    cajas.forEach(caja => caja.classList.remove('activo'));
}

function cargarCajas(tipo) {
  fetch('back-end/crossdocking/crossdocking.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: 'tipo=' + encodeURIComponent(tipo)
  })
  .then(response => response.json())
  .then(data => {
    const contenedor = document.getElementById('contenedor-cajas');
    contenedor.innerHTML = ''; // Limpia las cajas anteriores

    data.cajas.forEach(caja => {
      const div = document.createElement('div');
      div.className = 'col-4 mitad_cajas caja-opcion';
      div.textContent = caja.descripcion;
    div.setAttribute('data-id', caja.id); // 👈 guardar ID
  div.setAttribute('data-descripcion', caja.descripcion); //
      contenedor.appendChild(div);
    });

    // Reasignar eventos click a las nuevas cajas
    const cajas = document.querySelectorAll('.caja-opcion');
    cajas.forEach(caja => {
      caja.addEventListener('click', () => {
        cajas.forEach(c => c.classList.remove('activo'));
        caja.classList.add('activo');
      });
    });
  })
  .catch(error => {
    console.error('Error en la carga de cajas:', error);
  });
}




function actualizarTotalBultos(numeroPedido) {
    console.log('actualizarTotalBultos()', { numeroPedido });

  fetch('back-end/crossdocking/crossdocking.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: 'numero_pedido_c=' + encodeURIComponent(numeroPedido)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      document.getElementById('totalBultos').innerText = data.total;
    } else {
      console.error('Error al consultar total de bultos');
    }
  })
  .catch(error => {
    console.error('Error en la consulta de bultos:', error);
  });
}
async function finalizarGenerarEtiquetas() {
    const numeroPedido = document.getElementById('pedido').innerText.trim();

    if (!numeroPedido) {
        Swal.fire('No se encontró número de pedido.', '', 'error');
        return;
    }

    const confirmacion = await Swal.fire({
        title: '¿Qué desea hacer?',
        text: "¿Desea generar las etiquetas y abrir para impresión o solo finalizar?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Generar e Imprimir',
       
        showDenyButton: true,
        cancelButtonText: 'Cancelar'
    });

    if (confirmacion.isConfirmed) {
        // ✅ Generar e imprimir
        try {
            await $.get(`back-end/crossdocking/crossdocking.php?pedido=${numeroPedido}`, async function (response) {
                let o = JSON.parse(response);
                o = o[0];
                console.log(o);

                if (o.estado == 200) {
                    // Abrir ventana con el PDF
                    await window.open(`${IMPRESORA}/orion/etiqueta_crossdocking.php?numero_pedido=${numeroPedido}`);

                    // Refrescar página después
                    setTimeout(() => {
             $('#modal_bultos').modal('hide');
                        tablaPendientes('CARGADO');
                    }, 1500);
                } else {
                    Swal.fire('Error al generar etiquetas', 'Por favor contactar a soporte.', 'info');
                }
            });
        } catch (error) {
            console.error('Error en el proceso:', error);
            Swal.fire('Error al comunicarse con el servidor', '', 'error');
        }

    } else if (confirmacion.isDenied) {
        // ✅ Solo finalizar, no imprimir
        try {
            await $.get(`back-end/crossdocking/crossdocking.php?pedido_impreso=${numeroPedido}`, function (response) {
                let o = JSON.parse(response);
                o = o[0];
                console.log(o);

                if (o.estado == 200) {
                    Swal.fire('Pedido finalizado', 'Puede imprimir las etiquetas más tarde.', 'success')
                    .then(() => {
             $('#modal_bultos').modal('hide');
                       tablaPendientes('CARGADO');
                    });
                } else {
                    Swal.fire('Error al finalizar', 'Por favor contactar a soporte.', 'info');
                }
            });
        } catch (error) {
            console.error('Error en el proceso:', error);
            Swal.fire('Error al comunicarse con el servidor', '', 'error');
        }
    }
}

$(document).ready(function() {
    $('#ordenesTable').DataTable({
        "searching": true,
        "ordering": true,
        "destroy": true,
        language: {
            url: '//cdn.datatables.net/plug-ins/2.1.8/i18n/es-MX.json',
        },
    });
});

function obtenerClaseEstado(estado) {
  switch (estado) {
    case 'CARGADO':
      return 'badge bg-info';        // Azul celeste
    case 'FINALIZADO SIN IMPRESIÓN':
      return 'badge bg-warning text-dark'; // Amarillo
    case 'ETIQUETAS IMPRESAS':
      return 'badge bg-success';     // Verde
    case 'DESPACHADO':
      return 'badge bg-secondary';   // Gris oscuro
    default:
      return 'badge bg-light text-dark'; // Color neutro por defecto
  }
}

function obtenerClaseBotonEstado(estado) {
  switch (estado) {
    case 'CARGADO':
      return 'btn btn-info';         // Azul claro
    case 'FINALIZADO SIN IMPRESIÓN':
      return 'btn btn-warning text-dark'; // Amarillo
    case 'ETIQUETAS IMPRESAS':
      return 'btn btn-success';      // Verde éxito
    case 'DESPACHADO':
      return 'btn btn-secondary';    // Gris oscuro
    default:
      return 'btn btn-light';         // Fondo blanco por defecto
  }
}
function obtenerIconoEstado(estado) {
  switch (estado) {
    case 'CARGADO':
      return 'fas fa-hourglass-half'; // Reloj de arena
    case 'FINALIZADO SIN IMPRESIÓN':
      return 'fas fa-check-circle';   // Check verde
    case 'ETIQUETAS IMPRESAS':
      return 'fas fa-print';          // Impresora
    case 'DESPACHADO':
      return 'fas fa-truck';          // Camión
    default:
      return 'fas fa-box';            // Caja genérica
  }
}

function imprimirTodosPendientes() {
    Swal.fire({
        title: '¿Desea imprimir todas las etiquetas pendientes?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, imprimir todo',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Abrir el nuevo PHP que genera el PDF masivo
  
            window.open(`${IMPRESORA}/orion/etiqueta_crossdocking_masivo.php`);
       // Refrescar página después
                    setTimeout(() => {
             $('#modal_bultos').modal('hide');
                        tablaPendientes('FINALIZADO SIN IMPRESIÓN');
                    }, 1500);
      
        }
    });
}

function despacharTodosPendientes() {
  Swal.fire({
    title: '¿Está seguro?',
    text: 'Se despacharán todos los pedidos que estén completamente confirmados.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, despachar todos',
    cancelButtonText: 'Cancelar'
  }).then(async (result) => {
    if (result.isConfirmed) {
      try {
        const response = await fetch('back-end/crossdocking/crossdocking.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: 'despachar_todos=despachar_todos'
        });
        const data = await response.json();

        if (data.success) {
          Swal.fire('¡Éxito!', data.message, 'success');
      tablaPendientes('ETIQUETAS IMPRESAS');
          // Aquí podrías recargar tabla de pendientes si tienes una
          // tablaPendientes();
        } else {
          Swal.fire('Error', data.message, 'error');
        }
      } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'No se pudo completar el proceso.', 'error');
      }
    }
  });
}
function exportarTablaAExcelSimple(idTabla, nombreArchivo = 'reporte') {
    let tabla = document.getElementById(idTabla);
    let filas = tabla.querySelectorAll('tr');

    let csv = [];
    
    filas.forEach(fila => {
        let columnas = fila.querySelectorAll('th, td');
        let filaCsv = [];
        columnas.forEach(columna => {
            let texto = columna.innerText.replace(/\n/g, ' ').replace(/,/g, ''); // Eliminar saltos y comas
            filaCsv.push('"' + texto.trim() + '"');
        });
        csv.push(filaCsv.join(','));
    });

    // Convertir array CSV a string
    let csvString = csv.join('\n');

    // Crear enlace para descargar
    let enlace = document.createElement('a');
    enlace.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csvString);
    enlace.target = '_blank';
    enlace.download = nombreArchivo + '.csv';

    document.body.appendChild(enlace);
    enlace.click();
    document.body.removeChild(enlace);
}
function tablaGeneralPedidos() {
  const fechaInicial = $('#fechaInicial').val();
  const fechaFinal = $('#fechaFinal').val();
  const estado = $('#estadoFiltro').val();
   const pedido = $('#pedidoFiltro').val();

  $.get(`back-end/crossdocking/crossdocking.php`, { 
      listar_pedidos_general: 'listar_pedidos_general', 
      estadoF: estado, 
     pedidoF: pedido,
      fechaInicial: fechaInicial, 
      fechaFinal: fechaFinal 
  }, function(response){
        let datos = JSON.parse(response); 
        console.log(datos); 
        let tableContent = '';
        datos.forEach(function(row){
            tableContent += `
                <tr>
                <td>
                    <a href="#" onclick="reimprimirEtiquetas('${row.doc_comer}')" class="btn btn-secondary btn-sm ml-2" title="Reimprimir etiquetas">
                      <i class="fas fa-print"></i>
                    </a>
                    <a href="#" onclick="reintegrarPedido('${row.doc_comer}')" class="btn btn-warning btn-sm ml-2" title="Reintegrar despacho">
                      <i class="fas fa-truck"></i>
                    </a>
          
                </td>
                <td>${row.doc_comer}</td>
                <td>${row.remesa}</td>
                <td>${row.fe_creac}</td>
                <td>${row.cliente}</td>
                <td>${row.direccion}</td>
                <td>${row.ciudad_destino}</td>
                <td>${row.frio}</td>
                <td>${row.seco}</td>
                <td><span class="${obtenerClaseEstado(row.estado)}">${row.estado}</span></td>
                </tr>
            `;
        });

        $('#filas-pedidos').html(tableContent);  
$('#ordenesTable2').DataTable({
    paging: false, // 🔥 Desactivar paginación
    searching: false,
    ordering: false,
    destroy: false,
    language: {
        url: '//cdn.datatables.net/plug-ins/2.1.8/i18n/es-MX.json',
    }
});	
    }).fail(function(error) {
        console.log('Error en la solicitud:', error);
    });
  
}

function reimprimirEtiquetas(pedido) {
  window.open(`${IMPRESORA}/orion/etiqueta_crossdocking.php?numero_pedido=${pedido}`, '_blank');
}

async function obtenerPesoBalanza() {
    try {
        const response = await fetch('https://logissystem.com/devorion/back-end/crossdocking/api_peso_balanza.php?balanza=1');
        const data = await response.json();

        let peso = data.peso || '';
        peso = parseFloat(peso);

		if(peso == 0 && document.getElementById('peso').value != '' ){
			peso = document.getElementById('peso').value;
		}	
		document.getElementById('peso').value = peso;
		
			
    
        return peso;

    } catch (error) {
        alert('Error al obtener el peso: ' + error);
        return null;
    }
}

function reintegrarPedido(pedido) {
  Swal.fire({
    title: '¿Seguro que deseas volver a despachar este pedido?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, volver a despachar',
    cancelButtonText: 'Cancelar'
  }).then(async (result) => {
    if (result.isConfirmed) {
      try {
        const response = await fetch('back-end/crossdocking/crossdocking.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'tipo=enviar_despacho_manual&pedido=' + encodeURIComponent(pedido)
        });
        const data = await response.json();

        if (data.success) {
          Swal.fire('Éxito', data.message, 'success');
          tablaGeneralPedidos(); // 🔥 Refrescamos tabla general
        } else {
          Swal.fire('Error', data.message, 'error');
        }
      } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'Error en conexión.', 'error');
      }
    }
  });
}

function abrirModalServicio(pedido, tipoServicioActual) {
  $('#pedidoServicio').val(pedido);
  $('#tipoServicioSelect').val(tipoServicioActual);
  $('#tipoAgenciaSelect').val(tipoAgenciaSelect);
  $('#modal_tipo_servicio').modal('show');
}

async function guardarCambioServicio() {
  const pedido = $('#pedidoServicio').val();
  const tipoServicio = $('#tipoServicioSelect').val();
  const tipoAgencia = $('#tipoAgenciaSelect').val();

  try {
    const response = await fetch('back-end/crossdocking/crossdocking.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `pedido_servicio=${encodeURIComponent(pedido)}&tipo_servicio_c=${encodeURIComponent(tipoServicio)}&agencia=${encodeURIComponent(tipoAgencia)}`
    });
    const data = await response.json();

    if (data.success) {
      Swal.fire('¡Éxito!', data.message, 'success');
      $('#modal_tipo_servicio').modal('hide');
      tablaPendientes('PENDIENTE POR DESPACHAR'); // 🔥 Recarga tabla
    } else {
      Swal.fire('Error', data.message, 'error');
    }
  } catch (error) {
    console.error('Error:', error);
    Swal.fire('Error', 'No se pudo actualizar el tipo de servicio.', 'error');
  }
}

function trasladarTodosPaqueteo() {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Se trasladarán todos los pedidos PAQUETEO con estado ETIQUETAS IMPRESAS.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, trasladar todos',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('back-end/crossdocking/crossdocking.php', {
                trasladar_todos_paqueteo: 'trasladar_todos_paqueteo'
            }, function(response) {
                let res = JSON.parse(response);

                if (res.success) {
                    Swal.fire('Éxito', res.message, 'success');
                    tablaPendientes('ETIQUETAS IMPRESAS');
                } else {
                    Swal.fire('Aviso', res.message, 'info');
                }
            });
        }
    });
}

function recepcionarTodos() {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Se recepcionarán todos los pedidos en estado TRASLADO A CEDI.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, recepcionar todos',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('back-end/crossdocking/crossdocking.php', {
                recepcionar_todos: 'recepcionar_todos'
            }, function(response) {
                let res = JSON.parse(response);

                if (res.success) {
                    Swal.fire('Éxito', res.message, 'success');
                    tablaPendientes('TRASLADO A CEDI');
                } else {
                    Swal.fire('Aviso', res.message, 'info');
                }
            });
        }
    });
}



// Guardar datos del registro manual FRÍO/SECO
function saveCajasSimple() {
    const pedido = document.getElementById('pedido').innerText.trim();
    const guia = document.getElementById('guia').innerText.trim();
    const cajasTotales = parseInt(document.getElementById('cajasTotales').value) || 0;
    const cajasFrio = parseInt(document.getElementById('cajasFrio').value) || 0;
    const cajasSeco = parseInt(document.getElementById('cajasSeco').value) || 0;
    const pesoTotal = parseFloat(document.getElementById('pesoTotal').value) || 0;
    const tipoServicio = $('#tipoServicioSelect').val();

    // Validación básica
    if (!pedido) {
        Swal.fire('Error', 'No hay pedido seleccionado', 'error');
        return;
    }
    if (cajasTotales < 1) {
        Swal.fire('Error', 'Debes ingresar el número de cajas totales', 'error');
        return;
    }
    if (cajasFrio + cajasSeco > cajasTotales) {
        Swal.fire('Error', 'La suma de cajas FRÍO y SECO no puede superar las cajas totales', 'error');
        return;
    }

    fetch('back-end/crossdocking/crossdocking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `registro_cajas_simple=1&pedido=${encodeURIComponent(pedido)}&guia=${encodeURIComponent(guia)}&cajasTotales=${cajasTotales}&cajasFrio=${cajasFrio}&cajasSeco=${cajasSeco}&pesoTotal=${pesoTotal}&tipoServicio=${encodeURIComponent(tipoServicio)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Guardado', 'Registro manual guardado correctamente', 'success');
            actualizarTotalBultos(pedido); // <-- Actualiza el total
                    mostrarSeccion('cajas'); // <-- Mantente en el tab manual

        } else {
            Swal.fire('Error', data.message || 'No se pudo guardar', 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Error en la petición', 'error');
    });
}
function imprimirEtiquetaPDF() {
  const pedido = document.getElementById('pedido').innerText.trim();
  window.open(`back-end/crossdocking/etiqueta_pdf.php?numero_pedido=${pedido}`, '_blank');
}
function saveManual() {
    const form = document.getElementById('formulario-manual');
    const formData = new FormData(form);

    fetch('back-end/crossdocking/crossdocking.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Pedido guardado correctamente', '', 'success');
            $('#modal_agregar').modal('hide');
            tablaPendientes('CARGADO'); // Recarga la tabla si lo deseas
        } else {
            Swal.fire('Error', data.message || 'No se pudo guardar', 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Error en la petición', 'error');
    });
}

////////////////////////////

// EDITAR

