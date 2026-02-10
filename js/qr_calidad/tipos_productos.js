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
});



// Simulación de datos 
let tiposProducto = [];

let editandoTipoId = null;



const bloqueosPorTipo = {
    SA: "0000000000",
    MM: "0000000010",
    SC: "0000000020",
    IN: "0000000030",
    MR: "0000000040",
    NV: "0000000050",
    DE: "0000000060",
    PM: "0000000070",
    NS: "0000000080",
    CF: "0000000090",
    PV: "00000000A0",
    MI: "00000000B0",
    AR: "00000000C0",
    CFN: "00000000D0",
    SO: "00000000E0",
    EC: "00000000F0",
    ST: "00000000G0",
    OS: "00000000H0",
    FA: "00000000I0",
    NI: "00000000J0",
    PC: "00000000M0",
    NC: "00000000N0",
    MK: "00000000P0",
    BY: "00000000Q0",
    PCV: "00000000R0",
    PP: "00000000S0",
    TE: "00000000T0",
    VE: "00000000V0",
    RS: "00000000X0",
    SE: "00000000Z0",
    PA: "1000000000"
};


function cargarTiposProducto() {
    $.get('back-end/api/tipos_productos.php', {accion: 'listar'}, function(data) {
        tiposProducto = data;
        renderTiposProducto();
    }, 'json');
}


function renderTiposProducto() {
    let html = '';
    tiposProducto.forEach(e => {
        html += `
        <tr>
            <td>${e.calificacion}</td>
            <td>${e.cdescripcion}</td>
            <td><span class="badge" style="background:${e.color};width:24px;height:24px;display:inline-block;border-radius:50%;">&nbsp;</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editarTipoProducto('${e.tipoart}')">Editar</button>
                <button class="btn btn-sm btn-outline-danger" onclick="eliminarTipoProducto('${e.tipoart}')">Eliminar</button>
            </td>
        </tr>`;
    });
    $('#tabla-tipos-producto').html(html);
}

function limpiarFormularioTipo() {
    $('#calificacion-tipo').val('PT').prop('disabled', false);
    $('#color-tipo').val('#007bff');
    editandoTipoId = null;
    $('#form-tipo-producto button[type="submit"]').text('Agregar');
}

$('#form-tipo-producto').on('submit', function(e) {
    e.preventDefault();
    const tipoart = $('#calificacion-tipo').val();
    const color = $('#color-tipo').val();
    const calificacion = bloqueosPorTipo[tipoart] || ""; // Usa el bloqueo por defecto
    const cdescripcion = $('#calificacion-tipo option:selected').text();
    if (!editandoTipoId && tiposProducto.some(e => e.calificacion === calificacion)) {
        Toast.fire({ icon: "warning", title: "¡La calificación ya está creada!" });
        return;
    }


    if (editandoTipoId) {
        $.post('back-end/api/tipos_productos.php', {
            accion: 'actualizar',
            tipoart,
            calificacion,
            cdescripcion,
            color
        }, function(resp){
            cargarTiposProducto();
            limpiarFormularioTipo();
            Toast.fire({ icon: "success", title: "Tipo de producto editado correctamente" });
        }, 'json');
    } else {
        $.post('back-end/api/tipos_productos.php', {
            accion: 'agregar',
            tipoart,
            calificacion,
            cdescripcion,
            color
        }, function(resp){
            cargarTiposProducto();
            limpiarFormularioTipo();
            Toast.fire({ icon: "success", title: "Tipo de producto agregado correctamente" });
        }, 'json');
    }
});
window.editarTipoProducto = function(tipoart) {
    const tipo = tiposProducto.find(e => e.tipoart === tipoart);
    if (tipo) {
        $('#calificacion-tipo').val(tipo.tipoart).prop('disabled', true); // Muestra el tipo en el select y lo bloquea
        $('#color-tipo').val(tipo.color);
        editandoTipoId = tipoart;
        $('#form-tipo-producto button[type="submit"]').text('Actualizar');
    }
};

window.eliminarTipoProducto = function(tipoart) {
    Swal.fire({
        title: '¿Eliminar tipo de producto?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true, 
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('back-end/api/tipos_productos.php', {accion: 'eliminar', tipoart}, function(resp){
                cargarTiposProducto();
                limpiarFormularioTipo();
                Toast.fire({ icon: "success", title: "Tipo de producto eliminado" });
            }, 'json');
        }
    });
};


$(document).ready(function() {
    cargarTiposProducto();
});