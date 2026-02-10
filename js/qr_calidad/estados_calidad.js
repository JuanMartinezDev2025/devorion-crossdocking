//Toast para notificaciones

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

let estados = [];
let editandoId = null;
// Cargar estados desde el backend
function cargarEstados() {
    $.get('back-end/api/estados_calidad.php', {accion: 'listar'}, function(data) {
        estados = data;
        renderEstados();
    }, 'json');
}

function renderEstados() {
    let html = '';
    estados.forEach(e => {
        html += `
        <tr>
            <td>${e.descripcion}</td>
            <td>${e.calificacion}</td>
            <td><span class="badge" style="background:${e.color};width:24px;height:24px;display:inline-block;border-radius:50%;">&nbsp;</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editarEstado(${e.id})">Editar</button>
                <button class="btn btn-sm btn-outline-danger" onclick="eliminarEstado(${e.id})">Eliminar</button>
            </td>
        </tr>`;
    });
    $('#tabla-estados').html(html);
}

function limpiarFormulario() {
    $('#descripcion').val('').prop('disabled', false);
    $('#calificacion').val('000000000000').prop('disabled', false);
    $('#color').val('#6f42c1');
    editandoId = null;
    $('#form-estado button[type="submit"]').text('Agregar');
}

// Al enviar el formulario
$('#form-estado').on('submit', function(e) {
    e.preventDefault();
    const descripcion = $('#calificacion option:selected').text();
    const calificacion = $('#calificacion').val();
    const color = $('#color').val();

    // Validar si ya existe la calificación (solo al agregar, no al editar)
    if (!editandoId && estados.some(e => e.calificacion === calificacion)) {
        Toast.fire({ icon: "warning", title: "¡Estado ya agregado!" });
        return;
    }

    if (editandoId) {
        $.post('back-end/api/estados_calidad.php', {
            accion: 'editar',
            id: editandoId,
            descripcion,
            calificacion,
            color
        }, function(resp) {
            cargarEstados();
            limpiarFormulario();
            Toast.fire({ icon: "success", title: "Estado editado correctamente" });
        }, 'json');
    } else {
        $.post('back-end/api/estados_calidad.php', {
            accion: 'agregar',
            descripcion,
            calificacion,
            color
        }, function(resp) {
            cargarEstados();
            limpiarFormulario();
            Toast.fire({ icon: "success", title: "Estado agregado correctamente" });
        }, 'json');
    }
});

// Editar estado
window.editarEstado = function(id) {
    const estado = estados.find(e => e.id == id);
    if (estado) {
        $('#calificacion').val(estado.calificacion).prop('disabled', true);
        $('#color').val(estado.color);
        editandoId = id;
        $('#form-estado button[type="submit"]').text('Actualizar');
    }
};
window.eliminarEstado = function(id) {
    Swal.fire({
        title: '¿Eliminar estado?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('back-end/api/estados_calidad.php', {accion: 'eliminar', id}, function(resp){
                cargarEstados();
                Toast.fire({ icon: "success", title: "Estado eliminado" });
            }, 'json');
        }
    });
};

$(document).ready(function() {
    cargarEstados();
});