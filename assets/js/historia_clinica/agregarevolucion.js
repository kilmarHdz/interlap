let datosDiagnosticosInter = [];



document.addEventListener('DOMContentLoaded', function() {

    let interconsultaForms = document.getElementById('formInterconsultaMod');



    if(interconsultaForms !== null) {

        agregarDiagnosticosInterconsultaBD();

    }

});



function agregarDiagnosticosInterconsultaBD() {

    const datoInterconsultaBD = document.getElementById("diagnosticos_otros").value;

    var diagnosticosSeparados = datoInterconsultaBD.split(',');



    diagnosticosSeparados.forEach(function(elemento) {

        datosDiagnosticosInter.push(elemento);

    });

    actualizarListaDiagnosticosInter();

}



function agregarDiagnosticosInterconsulta() {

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



        datosDiagnosticosInter.push(nuevoDato);

        actualizarListaDiagnosticosInter();

        inputDato.value = "";

    }

}



function eliminarDianosticoInter(index) {

    datosDiagnosticosInter.splice(index, 1);

    actualizarListaDiagnosticosInter();

}



function actualizarListaDiagnosticosInter() {

    const listaDatos = document.getElementById("listaDatos");

    listaDatos.innerHTML = "";



    datosDiagnosticosInter.forEach((dato, index)=> {

        const li = document.createElement("li");

        li.textContent = dato



        li.classList.add("lista-diagnostico");



        //Agregar boton para eliminar elemento

        const btnEliminar = document.createElement("button");

        btnEliminar.textContent = "Eliminar";

        btnEliminar.classList.add("btn-eliminar");

        btnEliminar.addEventListener("click", function() {

            eliminarDianosticoInter(index);

        });



        li.appendChild(btnEliminar);

        listaDatos.appendChild(li);

    });

}



function validarDatosEvolucion() {

    let interconsultaForm = document.getElementById('formInterconsulta');



    if(interconsultaForm !== null) {

        let hojaIngresoEgreso = document.getElementById('idIngreso').value;

        let pa1a = document.getElementById('pa1a').value;

        let pulso1a = document.getElementById('pulso1a').value;

        let fr1a = document.getElementById('fr1a').value;

        let t1a = document.getElementById('t1a').value;

        let estatura = document.getElementById('estatura').value;

        let peso = document.getElementById('pesoahorita').value;

        let diagnostico_principal = document.getElementById("diagnostico").value;



        if(hojaIngresoEgreso == "") {

            Swal.fire({

                icon: 'error',

                title: 'Debe seleccionar una hoja de ingreso',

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



        function validarNum2(valor) {

            const patron = /^[0-9\/]+$/;

            return patron.test(valor);

        }



        if(!validarNum2(pa1a)) {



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



        //funcion de agregar datos

        enviarDatosEvolucion();

    }

}



function validarDatosEvolucionMod() {

    let interconsultaFormMod = document.getElementById('formInterconsultaMod');



    if(interconsultaFormMod !== null) {

        let hojaIngresoEgreso = document.getElementById('idIngreso').value;

        let pa1a = document.getElementById('pa1a').value;

        let pulso1a = document.getElementById('pulso1a').value;

        let fr1a = document.getElementById('fr1a').value;

        let t1a = document.getElementById('t1a').value;

        let estatura = document.getElementById('estatura').value;

        let peso = document.getElementById('pesoahorita').value;

        let diagnostico_principal = document.getElementById("diagnostico").value;



        if(hojaIngresoEgreso == "") {

            Swal.fire({

                icon: 'error',

                title: 'Debe seleccionar una hoja de ingreso',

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



        function validarNum3(valor) {

            const patron = /^[0-9\/]+$/;

            return patron.test(valor);

        }



        if(!validarNum3(pa1a)) {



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



        enviarDatosEvolucionMod();

    }

}

function enviarDatosEvolucion() {

    const datosFormInterconsulta = {

        idIngreso: document.getElementById("idIngreso").value,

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

        diagnosticos: datosDiagnosticosInter,

    };



    let pidUrl = document.getElementById("pid").value;



    const xhr = new XMLHttpRequest();

    const url = 'controllers/historia_clinica/guardarDatosEvolucion.php';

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

                        title: 'Evolucion agregada exitosamente.',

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



    const params = Object.keys(datosFormInterconsulta).map(key => key + '=' + encodeURIComponent(datosFormInterconsulta[key])).join('&');

    xhr.send(params);

}




function enviarDatosEvolucionMod() {

    const datosFormInterconsulta = {

        idIngreso: document.getElementById("idIngreso").value,

        idControl: document.getElementById("idControl").value,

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

        diagnosticos: datosDiagnosticosInter,

    };



    let pidUrl = document.getElementById("pid").value;



    const xhr = new XMLHttpRequest();

    const url = 'controllers/historia_clinica/guardarDatosEvolucionMod.php';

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

                        title: 'Evolucion modificada exitosamente.',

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



    const params = Object.keys(datosFormInterconsulta).map(key => key + '=' + encodeURIComponent(datosFormInterconsulta[key])).join('&');

    xhr.send(params);

}