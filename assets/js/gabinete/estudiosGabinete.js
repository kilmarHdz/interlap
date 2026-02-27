
//---------------------------------------------------------------------------------------------------------------------------------------------

function enviarDatosGabinete() {
    // Verificamos si el arreglo datos_gabinete está vacío
    if (!datos_gabinete || datos_gabinete.length === 0) {
        // Si usas SweetAlert2 (que veo que lo tienes en el éxito), úsalo aquí también:
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe seleccionar el estudio de gabinete del buscador que se encuentra en el campo "Exámenes de Gabinete".',
            confirmButtonText: 'Entendido'
        });
        
        return; // Detenemos la ejecución de la función aquí
    }

    // Recopilar los datos del formulario
    const datosForm = {
        datosClinicos: document.getElementById("datosClinicos").value,
        pid: document.getElementById("pid").value,
        user: document.getElementById("user").value,
        gabinete: datos_gabinete
    };

    let pid = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/gabinete/guardarDatosEstGabinete.php';
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const data = xhr.responseText;
                //console.log('Respuesta del servidor PHP:', data);
                //console.log(data);
                // Realiza cualquier acción adicional después de guardar los datos
                if(data == 'Exito') {
                    Swal.fire({
                        icon: 'error',
                        icon: 'success',
                        title: 'Estudios agregados exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGabineteExams&pid='+pid+'>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };

    const params = Object.keys(datosForm).map(key => key + '=' + encodeURIComponent(datosForm[key])).join('&');
    xhr.send(params);
}