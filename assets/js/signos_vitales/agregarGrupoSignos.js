function guardarGrupoSignos() {
    const datosFormGrupoSignos = {
        fechaGrupo: document.getElementById("fechacirugia").value,
        tipoCirugia: document.getElementById("tipodecirugia").value,
        habitacion: document.getElementById("habitacion").value,
        pid: document.getElementById("pid").value,
    };

    let pidUrl = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/signos_vitales/agregarGrupoSignos.php';
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
        if(xhr.readyState === 4) {
            if(xhr.status === 200) {
                const data = xhr.responseText;
                console.log('Respuesta del servidor PHP:', data);
                console.log(data);
                // Realiza cualquier acción adicional después de guardar los datos
                if(data == 'Exito') {
                    Swal.fire({
                        icon: 'error',
                        icon: 'success',
                        title: 'Grupo agregado exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGruposSignos&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                } else if(data == "Existente") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ya existe un grupo para este paciente con esta fecha.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGruposSignos&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };

    const params = Object.keys(datosFormGrupoSignos).map(key => key + '=' + encodeURIComponent(datosFormGrupoSignos[key])).join('&');
    xhr.send(params);
}

function modificarGrupoSignos() {
    const datosFormModGrupoSignos = {
        fechaGrupo: document.getElementById("fechacirugia").value,
        tipoCirugia: document.getElementById("tipodecirugia").value,
        habitacion: document.getElementById("habitacion").value,
        idGrupo: document.getElementById("idGrupo").value,
        pid: document.getElementById("pid").value,
    };

    let pidUrl = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/signos_vitales/modificarGrupoSignos.php';
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
        if(xhr.readyState === 4) {
            if(xhr.status === 200) {
                const data = xhr.responseText;
                console.log('Respuesta del servidor PHP:', data);
                console.log(data);
                // Realiza cualquier acción adicional después de guardar los datos
                if(data == 'Exito') {
                    Swal.fire({
                        icon: 'error',
                        icon: 'success',
                        title: 'Grupo modificado exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGruposSignos&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                } else if(data == "Existente") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ya existe un grupo para este paciente con esta fecha.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGruposSignos&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };

    const params = Object.keys(datosFormModGrupoSignos).map(key => key + '=' + encodeURIComponent(datosFormModGrupoSignos[key])).join('&');
    xhr.send(params);
}

function borrarGrupoSignos(numero, id) {
    var agree = confirm("¿Seguro desea borrar el Grupo de Signos Vitales #" + numero +"?");
    if(agree) {
        window.location = "index.php?acc=eliminarGrupoSignos&id="+id;
    } else {
        return false;
    }
}