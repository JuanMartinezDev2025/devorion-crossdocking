function check_login() {

    let username = $('#username').val();
    let password = $('#password').val();

    const POSTDATA = {
        username: username,
        password: password,
        '_t': new Date().getTime() // Solo esto para evitar cache del POST
    }

    $.ajax({ // Cambiar $.post por $.ajax para agregar cache: false
        url: 'back-end/check-login.php',
        method: 'POST',
        data: POSTDATA,
        cache: false, // Solo esta línea para evitar cache
        success: function (resp) {
            console.log(resp);
            let datos = parseInt(resp);
            switch (datos) {
                case 100:
                    console.log('Por favor diligenciar los datos faltantes');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Autenticacion',
                        text: 'Por favor diligenciar los datos faltantes'
                    })
                    break;

                case 200:
                    // SIN el &_t= que causaba problemas
                    window.location.href = `${ENDPOINT}main.php?inicio`;
                    break;

                case 300:
                    // SIN el &_t= que causaba problemas
                    window.location.href = `${ENDPOINT}main.php?verficar_bulto`;
                    break;

                case 400:
                    console.log('Datos de acceso incorrectos');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Autenticacion',
                        text: 'Datos de acceso incorrectos'
                    })
                    break;
            }

            console.log(datos);
        }
    });
}

function logout() {
    $.ajax({ // Cambiar $.get por $.ajax para más control
        url: 'back-end/logout.php',
        method: 'GET',
        cache: false,
        success: function() {
            location.reload(true);
        }
    });
}