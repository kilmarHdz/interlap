let datos_medidas = [];
let datos_medicamentos = [];
let datos_examenes = [];
let datos_gabinete = [];


// Prevenir que el formulario se envíe al presionar Enter
document.querySelector("form").addEventListener("submit", function (event) {
    event.preventDefault(); // Evita el envío del formulario
});

// Manejar Enter en el input para agregar datos en lugar de enviar el formulario
document.getElementById("datoInputMedida").addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        event.preventDefault(); // Evita el comportamiento predeterminado
        agregarDatoMedidas();   // Llama a la función para agregar el dato
    }
});


// La función que se llama para cada input
function AddMedidaClonada(inputId) {
    const input = document.getElementById(inputId);  // Obtener el input por su id
    const nuevoDato = input.value;  // Obtener el valor del input

    if (nuevoDato.trim() !== "") {  // Asegurarse de que el valor no esté vacío
        datos_medidas.push(nuevoDato);  // Agregar el valor al array
        actualizarListaMedidas();  // Llamar a la función para actualizar la lista (si tienes esta función definida)
        input.value = "";  // Limpiar el valor del input
    }
}


function agregarDatoMedidas() {
    const inputDato = document.getElementById("datoInputMedida");
    const nuevoDato = inputDato.value;

    if (nuevoDato.trim() !== "") {
        /*if(nuevoDato.includes(',')) {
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
        }*/
        datos_medidas.push(nuevoDato);
        actualizarListaMedidas();
        inputDato.value = "";
    }
}

function actualizarListaMedidas() {
    const listaDatos = document.getElementById("listaDatosMedida");
    listaDatos.innerHTML = "";

    datos_medidas.forEach((dato, index) => {
        const li = document.createElement("li");
        li.textContent = dato;

        li.classList.add("lista-medidas");

        //Agregar un boton para eliminar el elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function () {
            eliminarDatoMedida(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function eliminarDatoMedida(index) {
    datos_medidas.splice(index, 1);
    actualizarListaMedidas();
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------

// La función que se llama para cada input
function AddMedicamentosClonados(inputId) {
    const input = document.getElementById(inputId);  // Obtener el input por su id
    const nuevoDato = input.value;  // Obtener el valor del input

    if (nuevoDato.trim() !== "") {  // Asegurarse de que el valor no esté vacío
        datos_medicamentos.push(nuevoDato);  // Agregar el valor al array
        actualizarListaMeds();  // Llamar a la función para actualizar la lista (si tienes esta función definida)
        input.value = "";  // Limpiar el valor del input
    }
}

function agregarDatoMeds() {
    const inputDato = document.getElementById("datoInputMeds");
    const nuevoDato = inputDato.value;

    if (nuevoDato.trim() !== "") {
        /*if(nuevoDato.includes(', ')) {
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
        }*/
        datos_medicamentos.push(nuevoDato);
        actualizarListaMeds();
        inputDato.value = "";
    }
}

function actualizarListaMeds() {
    const listaDatos = document.getElementById("listaDatosMeds");
    listaDatos.innerHTML = "";

    datos_medicamentos.forEach((dato, index) => {
        const li = document.createElement("li");
        li.textContent = dato;

        li.classList.add("lista-medicamentos");

        //Agregar un boton para eliminar el elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function () {
            eliminarDatoMeds(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function eliminarDatoMeds(index) {
    datos_medicamentos.splice(index, 1);
    actualizarListaMeds();
}

//---------------------------------------------------------------------------------------------------------------------------------------------
// La función que se llama para cada input
function AddExamenesClonados(inputId) {
    const input = document.getElementById(inputId);  // Obtener el input por su id
    const nuevoDato = input.value;  // Obtener el valor del input

    if (nuevoDato.trim() !== "") {  // Asegurarse de que el valor no esté vacío
        datos_examenes.push(nuevoDato);  // Agregar el valor al array
        actualizarListaExamenes();  // Llamar a la función para actualizar la lista (si tienes esta función definida)
        input.value = "";  // Limpiar el valor del input
    }
}

function agregarDatoExamenes(nombreExamen, grupoId) {
    const nuevoDato = {
        nombre: nombreExamen.trim(),
        grupo: grupoId
    };

    if (nuevoDato !== "") {
        datos_examenes.push(nuevoDato);
        actualizarListaExamenes();
        document.getElementById("datoInputExamen").value = "";
    }
}

function actualizarListaExamenes() {
    const listaDatos = document.getElementById("listaDatosExamen");
    listaDatos.innerHTML = "";

    datos_examenes.forEach((dato, index) => {
        const li = document.createElement("li");
        li.textContent = `${dato.nombre}`;

        li.classList.add("lista-examenes");

        //Agregar un boton para eliminar el elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function () {
            eliminarDatoExamen(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function eliminarDatoExamen(index) {
    datos_examenes.splice(index, 1);
    actualizarListaExamenes();
}

//---------------------------------------------------------------------------------------------------------------------------------------------

// La función que se llama para cada input
function AddGabineteClonados(inputId) {
    const input = document.getElementById(inputId);  // Obtener el input por su id
    const nuevoDato = input.value;  // Obtener el valor del input

    if (nuevoDato.trim() !== "") {  // Asegurarse de que el valor no esté vacío
        datos_gabinete.push(nuevoDato);  // Agregar el valor al array
        actualizarListaGabinete();  // Llamar a la función para actualizar la lista (si tienes esta función definida)
        input.value = "";  // Limpiar el valor del input
    }
}



function agregarDatoGabinete(nombreEstudio) {
    const nuevoDato = nombreEstudio.trim();

    if(nuevoDato !== "") {
        datos_gabinete.push(nuevoDato);
        actualizarListaGabinete();
        document.getElementById("datoInputGabinete").value = "";
    }
}

function agregarDatoGabinete1() {
    const Examen = document.getElementById("ExamenGab");
    const ExamenValue = Examen.innerText;

    const inputDato = document.getElementById("ExamenGabineteEspecifico");
    const nuevoDato = inputDato.value;  // Obtener el valor del input

    if(Examen !== ""){
        dato_final = ExamenValue + " ----- " + nuevoDato;
    }
    else{
        dato_final = ExamenValue;
    }
    
    datos_gabinete.push(dato_final);
    actualizarListaGabinete();
    document.getElementById("ExamenGabineteEspecifico").value = "";


    // Mostrar el div que contiene el input para especificar el examen
    document.getElementById("ExamenGabinete").style.display = "none";


}

function actualizarListaGabinete() {
    const listaDatos = document.getElementById("listaDatosGabinete");
    listaDatos.innerHTML = "";

    datos_gabinete.forEach((dato, index) => {
        const li = document.createElement("li");
        li.textContent = dato;

        li.classList.add("lista-gabinete");

        //Agregar un boton para eliminar el elemento
        const btnEliminar = document.createElement("button");
        btnEliminar.textContent = "Eliminar";
        btnEliminar.classList.add("btn-eliminar");
        btnEliminar.addEventListener("click", function () {
            eliminarDatoGabinete(index);
        });

        li.appendChild(btnEliminar);
        listaDatos.appendChild(li);
    });
}

function eliminarDatoGabinete(index) {
    datos_gabinete.splice(index, 1);
    actualizarListaGabinete();
}

//---------------------------------------------------------------------------------------------------------------------------------------------

function enviarDatosIndicaciones() {
    // Recopilar los datos del formulario
     // 1. Mostrar el estado de los arrays originales
    console.log("datos_medidas:", datos_medidas);
    console.log("datos_medicamentos:", datos_medicamentos);
    console.log("datos_examenes:", datos_examenes);
    console.log("datos_gabinete:", datos_gabinete);
    // Convertir `datos_examenes` de objetos a string "nombre|grupo,nombre|grupo"
    const examenesPlano = datos_examenes.map(e => `${e.nombre}|${e.grupo}`).join(',');
        console.log("examenesPlano:", examenesPlano);

    // Paso 2: Armar el objeto `datosForm`
    const datosForm = {
        id_grupo: document.getElementById("id_grupo").value,
        user: document.getElementById("user").value,
        pid: document.getElementById("pid").value,
        medidas: datos_medidas.join(','),           // Asegúrate que sea string
        medicamentos: datos_medicamentos.join(','), // Igual aquí
        examenes: examenesPlano,
        gabinete: datos_gabinete.join(',')          // Igual aquí
    };
    console.log("datosForm final:", datosForm);
    console.log("Exámenes a enviar:", datos_examenes);


    let idgrupo = document.getElementById("id_grupo").value;

    const xhr = new XMLHttpRequest();
    const url = 'controllers/indicaciones/guardarDatosIndicaciones.php';
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const data = xhr.responseText;
                  console.log("Respuesta recibida (readyState 4)");
            console.log("Status:", xhr.status);
            console.log("Respuesta texto:", xhr.responseText);
                // Realiza cualquier acción adicional después de guardar los datos
                if (data == 'Exito') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Indicaciones agregadas exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href=' + 'index.php?acc=vGrupoIndicaciones&proced=' + idgrupo + '>ACEPTAR</a>',
                    });
                }
            } else {
                console.error('Error en la solicitud:', xhr.status);
            }
        }
    };
    
    // 4. Convertir a formato x-www-form-urlencoded
    const params = Object.keys(datosForm)
        .map(key => key + '=' + encodeURIComponent(datosForm[key]))
        .join('&');
            console.log("params enviados:", params);

    xhr.send(params);
}