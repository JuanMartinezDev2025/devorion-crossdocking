console.log('info_producto.js cargado');
function getEstadoCalidad(bloqueos) {
    switch (bloqueos) {
        case "0000000000":
        case "000000000000":
            return { texto: "LIBERADO", color: "#22c55e" }; // Verde
        case "0200000000":
        case "020000000000":
            return { texto: "CUARENTENA", color: "#facc15" }; // Amarillo
        case "0300000000":
        case "030000000000":
            return { texto: "ORDEN DE MUESTREO", color: "#0ea5e9" }; // Celeste
        case "0400000000":
        case "040000000000":
            return { texto: "ORDEN ACTIVADA", color: "#6366f1" }; // Azul violeta
        case "0500000000":
        case "050000000000":
            return { texto: "MUESTREO FINALIZADO", color: "#a21caf" }; // Morado
        case "0600000000":
        case "060000000000":
            return { texto: "EN CALIDAD", color: "#f59e42" }; // Naranja
        case "0700000000":
        case "070000000000":
            return { texto: "RECHAZADO", color: "#ef4444" }; // Rojo
        case "0C00000000":
        case "0C0000000000":
            return { texto: "DEVOLUCIÓN CONSIGNACIÓN", color: "#14b8a6" }; // Verde agua
        case "0D00000000":
        case "0D0000000000":
            return { texto: "DEVOLUCIÓN", color: "#f472b6" }; // Rosa
        case "0E00000000":
        case "0E0000000000":
            return { texto: "REVISIÓN DEVOLUCIÓN", color: "#64748b" }; // Gris
        case "0F00000000":
        case "0F0000000000":
            return { texto: "BLOQUEADO", color: "#000" }; // Negro
        default:
            return { texto: "OTRO ESTADO", color: "#64748b" }; // Gris
    }
}

function getTipoProducto(tipoart) {
    switch (tipoart) {
        case "PT":
            return { texto: "PRODUCTO TERMINADO", color: "#2563eb" }; // Azul
        case "MP":
            return { texto: "MATERIA PRIMA", color: "#0ea5e9" }; // Celeste
        case "MA":
            return { texto: "MATERIA DE ACONDICIONAMIENTO", color: "#a21caf" }; // Morado
        case "PROM":
            return { texto: "MATERIAL PROMOCIONAL", color: "#f59e42" }; // Naranja
        case "MM":
            return { texto: "MUESTRAS MÉDICAS", color: "#f43f5e" }; // Rosa
        case "MO":
            return { texto: "MUESTRA ORIGAL", color: "#10b981" }; // Verde agua
        case "PP":
            return { texto: "PROCESO", color: "#facc15" }; // Amarillo
        default:
            return { texto: tipoart, color: "#64748b" }; // Gris
    }
}

function renderProducto(producto) {
    console.log('Producto a renderizar:', producto);

    document.getElementById('cod_cliente').textContent = `${producto.coddiv} - ${producto.desdiv}`;
    document.getElementById('cod_articulo').textContent = producto.codart;
    document.getElementById('desc_articulo').textContent = producto.desart;
    document.getElementById('ubicacion').textContent = producto.codubi;
    document.getElementById('area').textContent = producto.codarea;
    document.getElementById('lote').textContent = producto.codlot;
    document.getElementById('cantidad').textContent = producto.cantidad;
    document.getElementById('matricula').textContent = producto.codmat;
    document.getElementById('bloqueos').textContent = producto.bloqueos;

    const estadoElem = document.getElementById('estado_calidad');
    const tipoElem = document.getElementById('tipo_producto');

    // Mostrar ambos badges siempre, usando los valores del backend
    estadoElem.textContent = producto.estado_descripcion || '';
    estadoElem.style.background = producto.estado_color || '#64748b';
    estadoElem.style.display = '';

    tipoElem.textContent = producto.tipo_categoria || '';
    tipoElem.style.background = producto.tipo_color || '#64748b';
    tipoElem.style.display = '';

    estadoElem.style.color = "#fff";
    estadoElem.style.borderRadius = "12px";
    estadoElem.style.padding = "8px 24px";
    estadoElem.style.fontWeight = "bold";

    tipoElem.style.color = "#fff";
    tipoElem.style.borderRadius = "12px";
    tipoElem.style.padding = "8px 24px";
    tipoElem.style.fontWeight = "bold";
}


function mostrarModalUbicacion(producto, ubicaciones) {
    document.getElementById('modal-cliente').textContent = `${producto.coddiv} - ${producto.desdiv}`;
    document.getElementById('modal-codart').textContent = producto.codart;
    document.getElementById('modal-lote').textContent = ubicaciones[0].codlot;
    document.getElementById('modal-descripcion').textContent = producto.desart;
    
    const select = document.getElementById('modal-ubicaciones');
    const stockDisplay = document.getElementById('modal-stock');
    
    select.innerHTML = '';
    
    // Agregar opción por defecto
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.textContent = 'Seleccione una ubicación';
    select.appendChild(defaultOption);
    
    ubicaciones.forEach((ubic, idx) => {
        const opt = document.createElement('option');
        opt.value = idx;
        opt.textContent = `${ubic.codubi} - Stock: ${ubic.cantidad || 0}`;
        select.appendChild(opt);
    });
    
    // Evento para actualizar el stock cuando cambie la selección
    select.addEventListener('change', function() {
        const idx = this.value;
        if (idx === '') {
            stockDisplay.textContent = 'Seleccione una ubicación';
            stockDisplay.className = 'text-secondary fw-bold';
        } else {
            const ubicacionSeleccionada = ubicaciones[idx];
            stockDisplay.textContent = ubicacionSeleccionada.cantidad || '0';
            stockDisplay.className = 'text-success fw-bold';
        }
    });
    
    const modal = new bootstrap.Modal(document.getElementById('modalUbicacion'));
    modal.show();

    document.getElementById('btnSeleccionarUbicacion').onclick = function() {
        const idx = select.value;
        if (idx === '') {
            alert('Por favor seleccione una ubicación');
            return;
        }
        renderProducto({
            ...producto,
            ...ubicaciones[idx]
        });
        modal.hide();
    };
}


function formatearFechaAAAAMMDD(fecha) {
    if (!fecha || fecha.length !== 8) return '';
    return fecha.slice(0,4) + '-' + fecha.slice(4,6) + '-' + fecha.slice(6,8);
}

// Al cargar los datos del producto:


document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    const codigo = params.get('codigo');
    const lote = params.get('lote');
    if (!codigo || !lote) return;
    fetch(`/devorion/back-end/api/get_producto.php?codigo=${codigo}&lote=${lote}`)
    .then(async res => {
        const text = await res.text();
        console.log('Respuesta cruda backend:', text); // <-- LOG IMPORTANTE
        if (!res.ok) throw new Error('Error en la respuesta del servidor');
        if (!text) throw new Error('Respuesta vacía del backend');
        return JSON.parse(text);
    })
    .then(data => {
        console.log('Respuesta backend:', data);
        if (data && !data.error) {
            if (data.multiple) {
                mostrarModalUbicacion(data.producto, data.ubicaciones);
            } else {
                renderProducto(data);
            }
            $('#vencimiento').text(formatearFechaAAAAMMDD(data.caduci));
        } else {
            alert('Producto no encontrado');
        }
    })
    .catch(err => {
        alert('Error al obtener datos del producto: ' + err.message);
    });
});