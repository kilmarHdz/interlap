
function enviarDatosIndicaciones2() {
    // Recopilar los datos del formulario
    const datosForm = {
        id_grupo: document.getElementById("id_grupo").value,
        medidas: datos_medidas,
        medicamentos: datos_medicamentos,
        examenes: datos_examenes,
        gabinete: datos_gabinete
    };

    let idgrupo = document.getElementById("id_grupo").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/indicaciones_auto/guardarDatosIndicaciones.php';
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
                        title: 'Indicaciones agregadas exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGrupoIndicaciondesConjuntas&id='+idgrupo+'>ACEPTAR</a>',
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