let datos = [];

document.addEventListener('DOMContentLoaded', function() {
    let HxFormMod = document.getElementById('hxClinicaMod');

    let dg_otros = document.getElementById("diagnosticos_otros");
    if (dg_otros) {
        agregarDiagnosticosBD();
    }
});

function agregarDiagnosticosBD() {
    const datoBd = document.getElementById("diagnosticos_otros");
    if (!datoBd || !datoBd.value) return;

    var datosSeparados = datoBd.value.split(',');

    datosSeparados.forEach(function(elemento) {
        datos.push(elemento);
    });
    actualizarLista();
}

function agregarDato() {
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
        datos.push(nuevoDato);
        actualizarLista();
        inputDato.value = "";
    }
}

function eliminarDato(index) {
    datos.splice(index, 1);
    actualizarLista();
}


function actualizarLista() {
    const listaDatos = document.getElementById("listaDatos");
    listaDatos.innerHTML = "";

    datos.forEach((dato, index)=> {
        const li = document.createElement("li");
        li.textContent = dato;

        li.classList.add("lista-diagnostico");

        //Agregar un boton para eliminar el elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function() {
            eliminarDato(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function validarDatosHx() {
    let hxPrimeraVezForm = document.getElementById('hxClinica');

    if(hxPrimeraVezForm !== null) {
        let consultaPor = document.getElementById('consulta_por').value;
        let pa1a = document.getElementById('pa1a').value;
        let pulso1a = document.getElementById('pulso1a').value;
        let fr1a = document.getElementById('fr1a').value;
        let t1a = document.getElementById('t1a').value;
        let estatura = document.getElementById('estatura').value;
        let peso = document.getElementById('pesoahorita').value;
        let diagnostico_principal = document.getElementById("diagnostico_principal").value;

        if(consultaPor == "") {
            Swal.fire({
                icon: 'error',
                title: 'El campo *consulta por* no debe estar vacio',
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

        //const expresionRegular = /^[0-9.]+$/;
        const expresionRegular = /^[0-9.]*$/;

        if(!expresionRegular.test(estatura)) {
            console.log(expresionRegular.test(estatura));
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

        if(!expresionRegular.test(peso)) {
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

        enviarDatosHx();
    }
}

function validarDatosHxMod() {
    let hxPrimeraVezFormMod = document.getElementById('hxClinicaMod');

    if(hxPrimeraVezFormMod !== null) {
        let consultaPor = document.getElementById('consulta_por').value;
        let pa1a = document.getElementById('pa1a').value;
        let pulso1a = document.getElementById('pulso1a').value;
        let fr1a = document.getElementById('fr1a').value;
        let t1a = document.getElementById('t1a').value;
        let estatura = document.getElementById('estatura').value;
        let peso = document.getElementById('pesoahorita').value;
        let diagnostico_principal = document.getElementById("diagnostico_principal").value;

        if(consultaPor == "") {
            Swal.fire({
                icon: 'error',
                title: 'El campo *consulta por* no debe estar vacio',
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

        //const expresionRegular = /^[0-9.]+$/;
        const expresionRegular = /^[0-9.]*$/;

        if(!expresionRegular.test(estatura)) {
            console.log(expresionRegular.test(estatura));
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

        if(!expresionRegular.test(peso)) {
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

        enviarDatosHxMod();
    }
}

function enviarDatosHx() {
    // Recopilar los datos del formulario
    const datosForm = {
        consultaPor: document.getElementById("consulta_por").value,
        presenteenfermedad1a: document.getElementById("presenteenfermedad1a").value,
        pa1a: document.getElementById("pa1a").value,
        pulso1a: document.getElementById("pulso1a").value,
        fr1a: document.getElementById("fr1a").value,
        t1a: document.getElementById("t1a").value,
        estatura: document.getElementById("estatura").value,
        pesoahorita: document.getElementById("pesoahorita").value,
        complementofisico1a: document.getElementById("complementofisico1a").value,
        diagnostico_principal: document.getElementById("diagnostico_principal").value,
        antecedentes: document.getElementById("antecedentes").value,
        plan: document.getElementById("plan").value,
        observaciones: document.getElementById("observaciones").value,
        proximacita: document.getElementById("proximacita").value,
        cirugiaprogramada: document.getElementById("cirugiaprogramada").value,
        tipodecirugia: document.getElementById("tipodecirugia").value,
        pid: document.getElementById("pid").value,
        diagnosticos: datos,
    };

    let pidUrl = document.getElementById("pid").value;

    const xhr = new XMLHttpRequest();
    //const url = '../../interlap/sistema/controllers/historia_clinica/guardarDatosHx.php';
    const url = 'controllers/historia_clinica/guardarDatosHx.php';
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function () {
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
                        title: 'Historia agregada exitosamente.',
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

    const params = Object.keys(datosForm).map(key => key + '=' + encodeURIComponent(datosForm[key])).join('&');
    xhr.send(params);
}

function enviarDatosHxMod() {
    // Recopilar los datos del formulario
    const datosForm = {
        consultaPor: document.getElementById("consulta_por").value,
        presenteenfermedad1a: document.getElementById("presenteenfermedad1a").value,
        pa1a: document.getElementById("pa1a").value,
        pulso1a: document.getElementById("pulso1a").value,
        fr1a: document.getElementById("fr1a").value,
        t1a: document.getElementById("t1a").value,
        estatura: document.getElementById("estatura").value,
        pesoahorita: document.getElementById("pesoahorita").value,
        complementofisico1a: document.getElementById("complementofisico1a").value,
        diagnostico_principal: document.getElementById("diagnostico_principal").value,
        antecedentes: document.getElementById("antecedentes").value,
        plan: document.getElementById("plan").value,
        observaciones: document.getElementById("observaciones").value,
        proximacita: document.getElementById("proximacita").value,
        cirugiaprogramada: document.getElementById("cirugiaprogramada").value,
        tipodecirugia: document.getElementById("tipodecirugia").value,
        pid: document.getElementById("pid").value,
        idHx: document.getElementById("hxId").value,
        diagnosticos: datos,
    };

    let pidUrl = document.getElementById("pid").value;
    console.log(datosForm);

    const xhr = new XMLHttpRequest();
    //const url = '../../interlap/sistema/controllers/historia_clinica/guardarDatosHxMod.php';
    const url = 'controllers/historia_clinica/guardarDatosHxMod.php';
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
                        title: 'Historia agregada exitosamente.',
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

    const params = Object.keys(datosForm).map(key => key + '=' + encodeURIComponent(datosForm[key])).join('&');
    xhr.send(params);
}