let datosDiagnosticos = [];

document.addEventListener('DOMContentLoaded', function() {
    let subsecuenteForms = document.getElementById('formSubsecuenteMod');

    if(subsecuenteForms !== null) {
        agregarDiagnosticoSubsecuenteBD();
    }
});

function agregarDiagnosticoSubsecuenteBD() {
    const datoSubsecuenteBD = document.getElementById("diagnosticos_otros").value;
    var diagnosticosSeparados = datoSubsecuenteBD.split(',');

    diagnosticosSeparados.forEach(function(elemento) {
        datosDiagnosticos.push(elemento);
    });
    actualizarListaDiagnosticos();
}

function agregarDatoSubsecuente() {
    const inputDato = document.getElementById("datoInput");
    const nuevoDato = inputDato.value;

    if(nuevoDato.trim() !== "") {
        if(nuevoDato.includes(',')) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Simbolo "," no permitido ',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        datosDiagnosticos.push(nuevoDato);
        actualizarListaDiagnosticos();
        inputDato.value = "";
    }
}

function eliminarDatoSubsecuente(index) {
    datosDiagnosticos.splice(index, 1);
    actualizarListaDiagnosticos();
}

function actualizarListaDiagnosticos() {
    const listaDatos = document.getElementById("listaDatos");
    listaDatos.innerHTML = "";

    datosDiagnosticos.forEach((dato, index)=> {
        const li = document.createElement("li");
        li.textContent = dato;

        li.classList.add("lista-diagnostico");

        //Agregar boton para eliminar elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function() {
            eliminarDatoSubsecuente(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function validarDatosSubsecuente() {
    let subsecuenteForm = document.getElementById('formSubsecuente');

    if(subsecuenteForm !== null) {
        const expresionRegular = /^[0-9.]+$/;
        let hxClinica2 = document.getElementById('frmSubsecuente').value;
        let pa1a = document.getElementById('pa1a').value;
        let pulso1a = document.getElementById('pulso1a').value;
        let fr1a = document.getElementById('fr1a').value;
        let t1a = document.getElementById('t1a').value;
        let estatura = document.getElementById('estatura').value;
        let peso = document.getElementById('pesoahorita').value;
        let diagnostico_principal = document.getElementById("diagnostico").value;

        if(hxClinica2 == "") {
            Swal.fire({
                icon: 'error',
                title: 'Debe seleccionar una Consulta por 1a vez',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        function validarNum(valor) {
            const patron = /^[0-9\/]+$/;
            return patron.test(valor);
        }

        if(!validarNum(pa1a)) {
                
        } else {

            if(!pa1a.includes('/')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error en el formato, el formato correcto es ("xx/xx") o ("xxx/xxx")',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            } else {
                let parts = pa1a.split('/');

                let antes = parts[0].substring(0, 3);
                let despues = parts[1].substring(0, 3);

                if(antes < 0 || antes > 300 || despues < 0 || despues > 300) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error: valores deben ser en el rango de 0 a 300',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: true,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: true,
                        html: '',
                    });
                    return;
                }
            }
        }

        if(pulso1a < 0 || pulso1a > 200) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de pulso deben ser en el rango de 0 a 200',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        if(fr1a < 0 || fr1a > 100) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de frecuencia respiratoria deben ser en el rango de 0 a 100',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        if(t1a < 0 || t1a > 50) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de temperatura deben ser en el rango de 0 a 50',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        const expresionRegular2 = /^[0-9.]*$/;

        if(!expresionRegular2.test(estatura)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Estatura" solo acepta números y un punto decimal.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        if(!expresionRegular2.test(peso)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Peso" solo acepta números y un punto decimal.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        const expresionRegularLetrasNumeros = /^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ\s]{0,70}$/;

        if(!expresionRegularLetrasNumeros.test(diagnostico_principal)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Diagóstico principal" solo acepta letras y números.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        //funcion agregar datos
        enviarDatosSubsecuente();
    }
}

function validarDatosSubsecuenteMod() {
    let subsecuenteForm = document.getElementById('formSubsecuenteMod');

    if(subsecuenteForm !== null) {
        const expresionRegular = /^[0-9.]+$/;
        let hxClinica2 = document.getElementById('frmSubsecuenteMod').value;
        let pa1a = document.getElementById('pa1a').value;
        let pulso1a = document.getElementById('pulso1a').value;
        let fr1a = document.getElementById('fr1a').value;
        let t1a = document.getElementById('t1a').value;
        let estatura = document.getElementById('estatura').value;
        let peso = document.getElementById('pesoahorita').value;
        let diagnostico_principal = document.getElementById("diagnostico").value;


        if(hxClinica2 == "") {
            Swal.fire({
                icon: 'error',
                title: 'Debe seleccionar una Consulta por 1a vez',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        function validarNum(valor) {
            const patron = /^[0-9\/]+$/;
            return patron.test(valor);
        }

        if(!validarNum(pa1a)) {
            
        } else {

            if(!pa1a.includes('/')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error en el formato, el formato correcto es ("xx/xx") o ("xxx/xxx")',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            } else {
                let parts = pa1a.split('/');

                let antes = parts[0].substring(0, 3);
                let despues = parts[1].substring(0, 3);

                if(antes < 0 || antes > 300 || despues < 0 || despues > 300) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error: valores deben ser en el rango de 0 a 300',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: true,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: true,
                        html: '',
                    });
                    return;
                }
            }
        }

        if(pulso1a < 0 || pulso1a > 200) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de pulso deben ser en el rango de 0 a 200',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        if(fr1a < 0 || fr1a > 100) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de frecuencia respiratoria deben ser en el rango de 0 a 100',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }
        
        if(t1a < 0 || t1a > 50) {
            Swal.fire({
                icon: 'error',
                title: 'Error: valores de temperatura deben ser en el rango de 0 a 50',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        const expresionRegular2 = /^[0-9.]*$/;

        if(!expresionRegular2.test(estatura)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Estatura" solo acepta números y un punto decimal.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        if(!expresionRegular2.test(peso)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Peso" solo acepta números y un punto decimal.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        const expresionRegularLetrasNumeros = /^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ\s]{0,70}$/;

        if(!expresionRegularLetrasNumeros.test(diagnostico_principal)) {
            Swal.fire({
                icon: 'error',
                title: 'Error: Campo "Diagóstico principal" solo acepta letras y números.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: true,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: true,
                html: '',
            });
            return;
        }

        enviarDatosSubsecuenteMod();
    }
}

function enviarDatosSubsecuente() {
    const datosFormSubsecuente = {
        idHxClinica: document.getElementById("frmSubsecuente").value,
        pid: document.getElementById("pid").value,
        evolucion: document.getElementById("evolucion").value,
        pa: document.getElementById("pa1a").value,
        pulso: document.getElementById("pulso1a").value,
        fr: document.getElementById("fr1a").value,
        temp: document.getElementById("t1a").value,
        estatura: document.getElementById("estatura").value,
        peso: document.getElementById("pesoahorita").value,
        complementoFisico: document.getElementById("complementofisico").value,
        diagnostico_principal: document.getElementById("diagnostico").value,
        plan: document.getElementById("plan").value,
        cirugiaProgramada: document.getElementById("cirugiaprogramada").value,
        tipoCirugia: document.getElementById("tipodecirugia").value,
        proximaCita: document.getElementById("proximacita").value,
        observaciones: document.getElementById("observaciones").value,
        diagnosticos: datosDiagnosticos,
    };

    let pidUrl = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/historia_clinica/guardarDatosSubsecuente.php';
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
                        title: 'Consulta subsecuente agregada exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };

    const params = Object.keys(datosFormSubsecuente).map(key => key + '=' + encodeURIComponent(datosFormSubsecuente[key])).join('&');
    xhr.send(params);
}

function enviarDatosSubsecuenteMod() {
    const datosFormSubsecuente = {
        idHxClinica: document.getElementById("frmSubsecuenteMod").value,
        idControl: document.getElementById("idControl").value,
        evolucion: document.getElementById("evolucion").value,
        pa: document.getElementById("pa1a").value,
        pulso: document.getElementById("pulso1a").value,
        fr: document.getElementById("fr1a").value,
        temp: document.getElementById("t1a").value,
        estatura: document.getElementById("estatura").value,
        peso: document.getElementById("pesoahorita").value,
        complementoFisico: document.getElementById("complementofisico").value,
        diagnostico_principal: document.getElementById("diagnostico").value,
        plan: document.getElementById("plan").value,
        cirugiaProgramada: document.getElementById("cirugiaprogramada").value,
        tipoCirugia: document.getElementById("tipodecirugia").value,
        proximaCita: document.getElementById("proximacita").value,
        observaciones: document.getElementById("observaciones").value,
        diagnosticos: datosDiagnosticos,
    }

    let pidUrl = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    const url = '../../interlap/sistema/controllers/historia_clinica/guardarDatosSubsecuenteMod.php';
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
                        title: 'Consulta subsecuente modificada exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid='+pidUrl+'>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };

    const params = Object.keys(datosFormSubsecuente).map(key => key + '=' + encodeURIComponent(datosFormSubsecuente[key])).join('&');
    xhr.send(params);
}